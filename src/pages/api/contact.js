import { getSecret, PORTFOLIO_CONTACT_EMAIL } from 'astro:env/server';
import nodemailer from 'nodemailer';

export const prerender = false;

const emailPattern = /^[^\s@,<>]+@[^\s@,<>]+\.[^\s@,<>]+$/u;
const attempts = new Map();
let currentMinute;

function reply(message, status, headers = {}) {
    return Response.json({ message }, { status, headers: { 'Cache-Control': 'no-store', ...headers } });
}

function readMailSettings() {
    const read = (key) => (process.env[key] ?? getSecret(key))?.trim() || '';
    const host = read('MAIL_HOST') || 'smtp.gmail.com';
    const port = Number(read('MAIL_PORT') || 465);
    const user = read('MAIL_USERNAME');
    const from = read('MAIL_FROM_ADDRESS') || user;
    const fromName = read('MAIL_FROM_NAME') || 'Dianna Rain Romero';
    const recipient = read('PORTFOLIO_CONTACT_EMAIL') || PORTFOLIO_CONTACT_EMAIL;
    const rawPassword = read('MAIL_PASSWORD');
    const password = host.toLowerCase() === 'smtp.gmail.com' ? rawPassword.replace(/\s+/gu, '') : rawPassword;

    const invalid = [];
    if (!emailPattern.test(user)) invalid.push('MAIL_USERNAME');
    if (!password) invalid.push('MAIL_PASSWORD');
    if (!emailPattern.test(from)) invalid.push('MAIL_FROM_ADDRESS');
    if (!emailPattern.test(recipient)) invalid.push('PORTFOLIO_CONTACT_EMAIL');
    if (!Number.isInteger(port) || port < 1 || port > 65_535) invalid.push('MAIL_PORT');

    return { host, port, user, password, from, fromName, recipient, invalid };
}

export function GET() {
    const { invalid } = readMailSettings();
    const available = invalid.length === 0;

    return Response.json({ available }, {
        status: available ? 200 : 503,
        headers: { 'Cache-Control': 'no-store' },
    });
}

export async function POST(context) {
    const { request } = context;
    const origin = request.headers.get('origin');
    if (origin && origin !== new URL(request.url).origin) {
        return reply('Please open the contact form on the portfolio.', 403);
    }

    const contentType = request.headers.get('content-type')?.split(';')[0].trim();
    if (contentType !== 'application/json') {
        return reply('Please submit the contact form from the portfolio.', 415);
    }

    if (Number(request.headers.get('content-length')) > 32_768) {
        return reply('Your message is too long.', 413);
    }

    const body = await request.text();
    if (body.length > 32_768) {
        return reply('Your message is too long.', 413);
    }

    let fields;
    try {
        fields = JSON.parse(body);
    } catch {
        return reply('The message could not be read. Please try again.', 400);
    }

    const { name, email, subject, message } = fields ?? {};
    if (typeof name !== 'string' || !name.trim() || name.length > 120 || /[\r\n]/u.test(name)) {
        return reply('Enter a name of up to 120 characters.', 422);
    }
    if (typeof email !== 'string' || email.length > 254 || !emailPattern.test(email.trim())) {
        return reply('Enter a valid reply email address.', 422);
    }
    if (typeof subject !== 'string' || !subject.trim() || subject.length > 150 || /[\r\n]/u.test(subject)) {
        return reply('Enter a subject of up to 150 characters on one line.', 422);
    }
    if (typeof message !== 'string' || !message.trim() || message.length > 5000) {
        return reply('Enter a message of up to 5,000 characters.', 422);
    }

    const settings = readMailSettings();
    if (settings.invalid.length) {
        console.warn('Portfolio SMTP configuration unavailable.', { variables: settings.invalid });
        return reply('Email delivery is not available right now.', 503);
    }

    const minute = Math.floor(Date.now() / 60_000);
    if (minute !== currentMinute) {
        attempts.clear();
        currentMinute = minute;
    }

    let network = 'unknown';
    try {
        network = context.clientAddress;
    } catch {
        // Requests without a client address share a rate limit.
    }

    const count = attempts.get(network) ?? 0;
    if (count >= 5) {
        return reply('Too many messages. Please wait a minute and try again.', 429, { 'Retry-After': '60' });
    }
    attempts.set(network, count + 1);

    try {
        const transport = nodemailer.createTransport({
            host: settings.host,
            port: settings.port,
            secure: settings.port === 465,
            requireTLS: true,
            auth: { user: settings.user, pass: settings.password },
            connectionTimeout: 8_000,
            greetingTimeout: 8_000,
            socketTimeout: 12_000,
        });
        const sent = await transport.sendMail({
            from: { name: settings.fromName, address: settings.from },
            to: settings.recipient,
            replyTo: { name: name.trim(), address: email.trim() },
            subject: subject.trim(),
            text: `From: ${name.trim()} <${email.trim()}>\n\n${message.trim()}`,
        });

        if (!sent.accepted.length) {
            return reply('Your message could not be sent. Please try again later.', 502);
        }

        return reply('Your message has been sent.', 200);
    } catch (error) {
        console.error('Portfolio SMTP delivery failed.', { code: error.code, responseCode: error.responseCode });
        return reply('Your message could not be sent. Please try again later.', 502);
    }
}

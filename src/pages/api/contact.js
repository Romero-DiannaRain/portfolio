import {
    MAIL_FROM_ADDRESS,
    MAIL_FROM_NAME,
    MAIL_HOST,
    MAIL_PASSWORD,
    MAIL_PORT,
    MAIL_USERNAME,
    PORTFOLIO_CONTACT_EMAIL,
} from 'astro:env/server';
import nodemailer from 'nodemailer';

export const prerender = false;

const emailPattern = /^[^\s@,<>]+@[^\s@,<>]+\.[^\s@,<>]+$/u;
const attempts = new Map();
let currentMinute;

function reply(message, status, headers = {}) {
    return Response.json({ message }, { status, headers: { 'Cache-Control': 'no-store', ...headers } });
}

export async function POST({ request, clientAddress }) {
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

    const from = MAIL_FROM_ADDRESS || MAIL_USERNAME;
    if (!MAIL_USERNAME || !MAIL_PASSWORD?.trim() || !emailPattern.test(from) || !emailPattern.test(PORTFOLIO_CONTACT_EMAIL)) {
        return reply('Email delivery is not available right now.', 503);
    }

    const minute = Math.floor(Date.now() / 60_000);
    if (minute !== currentMinute) {
        attempts.clear();
        currentMinute = minute;
    }

    const count = attempts.get(clientAddress) ?? 0;
    if (count >= 5) {
        return reply('Too many messages. Please wait a minute and try again.', 429, { 'Retry-After': '60' });
    }
    attempts.set(clientAddress, count + 1);

    try {
        const transport = nodemailer.createTransport({
            host: MAIL_HOST,
            port: MAIL_PORT,
            secure: MAIL_PORT === 465,
            requireTLS: true,
            auth: { user: MAIL_USERNAME, pass: MAIL_PASSWORD },
            connectionTimeout: 8_000,
            greetingTimeout: 8_000,
            socketTimeout: 12_000,
        });
        const sent = await transport.sendMail({
            from: { name: MAIL_FROM_NAME, address: from },
            to: PORTFOLIO_CONTACT_EMAIL,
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

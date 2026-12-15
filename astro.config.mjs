import vercel from '@astrojs/vercel';
import { defineConfig, envField } from 'astro/config';

export default defineConfig({
    output: 'static',
    adapter: vercel({ maxDuration: 30 }),
    env: {
        schema: {
            PORTFOLIO_CONTACT_EMAIL: envField.string({
                context: 'server', access: 'public', default: 'diannarain.romero31@gmail.com',
            }),
            MAIL_HOST: envField.string({ context: 'server', access: 'secret', default: 'smtp.gmail.com' }),
            MAIL_PORT: envField.number({ context: 'server', access: 'secret', default: 465 }),
            MAIL_USERNAME: envField.string({ context: 'server', access: 'secret', optional: true }),
            MAIL_FROM_ADDRESS: envField.string({ context: 'server', access: 'secret', optional: true }),
            MAIL_FROM_NAME: envField.string({ context: 'server', access: 'secret', default: 'Dianna Rain Romero' }),
            MAIL_PASSWORD: envField.string({ context: 'server', access: 'secret', optional: true }),
        },
    },
});

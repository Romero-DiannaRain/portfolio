# Dianna's portfolio

Astro builds the portfolio at the repository root as a static page. The contact form sends mail through a Node.js function at `POST /api/contact`.

## Run locally

Use Node.js 22.12 or newer on the Node 22 line, or Node.js 24 LTS. In PowerShell, run the following from the repository root.

```powershell
npm.cmd install
npm.cmd run dev
```

Open `http://localhost:4321`. To verify a production build, run `npm.cmd run build`.

## Deploy to Vercel

1. Import the Git repository in Vercel. Select **Astro** and leave the root directory at the repository root. Vercel runs `npm run build` and uses the Astro adapter output.
2. Add the variables in `.env.example` under the project's **Environment Variables**. Put the Gmail App Password in `MAIL_PASSWORD` there. Locally, use `.env.local`. Keep both files with real credentials out of Git.
3. For a project-wide submission limit, add a Vercel Firewall rate-limit rule for `POST /api/contact` with five requests per minute per IP. The application also limits attempts within each function instance.
4. Deploy, then send a test from the deployed contact form and confirm it arrives in Gmail.

The contact form sends through Gmail SMTP and sets the visitor's email as `Reply-To`. It displays a delivery error if mail is unavailable. The site and project cards do not require a database.

<!DOCTYPE html>
<html lang="en" class="motion-safe:scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Dianna Rain Romero, a web developer based in Manila.">
  <meta name="theme-color" content="#210635">
  <title>dianna.dev | Dianna Rain Romero, Web Developer</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&amp;family=Montserrat:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="overflow-x-clip bg-midnight font-sans text-blush antialiased selection:bg-blush selection:text-midnight">
  @php
    $featuredTools = ['Laravel', 'PHP', 'Tailwind CSS', 'MySQL', 'API', 'Git'];
    $skillGroups = [
        'Frontend' => ['Tailwind CSS', 'Livewire', 'Alpine.js', 'Vue'],
        'Backend' => ['Laravel', 'PHP', 'REST APIs'],
        'Database' => ['MySQL'],
        'Tooling' => ['Composer', 'Git', 'Figma'],
    ];
    $projects = [
        [
            'file' => 'dental-ms',
            'name' => 'Dental Management System',
            'description' => 'A system for the PUP Taguig Dental Clinic where students, faculty, and staff can book dental appointments online and view their digital dental records.',
            'roles' => ['Backend Developer', 'Database Administrator'],
            'url' => 'https://dental-ms.inaebsit2027.com/login',
        ],
        ['file' => 'inkwell.blade.php', 'name' => 'Inkwell', 'description' => 'A blogging platform for writers with a clean editor, drafts, and scheduled posts.', 'stack' => ['Laravel', 'Blade', 'Alpine.js', 'Tailwind'], 'hidden' => true],
        ['file' => 'tally.vue', 'name' => 'Tally', 'description' => 'An expense tracker for small teams with receipts, categories, and monthly reports.', 'stack' => ['Laravel API', 'Vue', 'Tailwind'], 'hidden' => true],
    ];
    $visibleProjects = array_filter($projects, fn (array $project): bool => ! ($project['hidden'] ?? false));
    $email = filter_var(config('mail.portfolio_recipient'), FILTER_VALIDATE_EMAIL) ?: null;
  @endphp

  <a href="#content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-60 focus:rounded-lg focus:bg-blush focus:px-4 focus:py-2 focus:text-midnight">Skip to content</a>
  <div class="backdrop" aria-hidden="true"></div>

  <header class="site-header">
    <nav class="shell nav-layout" aria-label="Main navigation">
      <a href="#top" class="brand"><span aria-hidden="true">&gt;_</span> dianna.dev</a>
      <ul class="nav-links" role="list">
        <li><a href="#work">work</a></li>
        <li><a href="#skills">skills</a></li>
        <li><a href="#about">about</a></li>
      </ul>
      <a href="#contact" class="button button-small">Contact <span aria-hidden="true">&#8599;</span></a>
    </nav>
  </header>

  <main id="content" tabindex="-1">
    <section class="shell hero" aria-labelledby="hero-title">
      <div class="hero-copy">
        <p class="availability hero-enter" style="--step: 0"><span aria-hidden="true"></span> Available for work</p>
        <p class="prompt hero-enter" style="--step: 1" aria-hidden="true">$ whoami</p>
        <h1 id="hero-title" class="hero-title hero-enter" style="--step: 2">
          <span>Dianna Rain</span>
          <span>Romero</span>
        </h1>
        <p class="role hero-enter" style="--step: 3">
          <span class="sr-only">Web developer based in Manila, PH</span>
          <span class="role-mark" aria-hidden="true">&gt;</span>
          <span data-role aria-hidden="true">Web developer / Manila, PH</span><span class="caret" aria-hidden="true"></span>
        </p>
        <p class="hero-summary hero-enter" style="--step: 4">I develop intuitive, responsive web applications with a focus on functionality, usability, and thoughtful design.</p>
        <div class="hero-actions hero-enter" style="--step: 5">
          <a href="#work" class="button button-gradient">View my work <span aria-hidden="true">&#8600;</span></a>
          <a href="#contact" class="button">Get in touch <span aria-hidden="true">&#8599;</span></a>
        </div>
        <ul class="hero-tools tag-list hero-enter" style="--step: 6" role="list" aria-label="Featured technologies">
          @foreach ($featuredTools as $tool)
            <li>{{ $tool }}</li>
          @endforeach
        </ul>
      </div>

      <div class="portrait hero-enter" style="--step: 3">
        <div class="portrait-orbit" aria-hidden="true"></div>
        <div class="portrait-frame">
          <img src="{{ asset('images/profile-photo.jpg') }}" alt="Portrait of Dianna Rain Romero" width="1055" height="1491" fetchpriority="high">
        </div>
        <span class="portrait-tag portrait-tag-role" aria-hidden="true">&lt;Developer /&gt;</span>
        <span class="portrait-tag portrait-tag-status" aria-hidden="true">{ open_to_work: <b>true</b> }</span>
        <span class="portrait-tag portrait-tag-location" aria-hidden="true">// Manila, PH</span>
      </div>
    </section>

    <div class="technology-strip" data-ticker hidden>
      <div class="technology-viewport" aria-hidden="true">
        <div class="technology-track">
          @for ($copy = 0; $copy < 2; $copy++)
            <div class="technology-group">
              @foreach ([...$featuredTools, 'REST APIs', 'Responsive design'] as $tool)
                <span>{{ $tool }}</span>
              @endforeach
            </div>
          @endfor
        </div>
      </div>
      <button class="ticker-toggle" type="button" data-ticker-toggle aria-label="Pause technology ticker">Pause</button>
    </div>

    <section id="work" class="shell section-space" aria-labelledby="work-title">
      <h2 id="work-title" class="section-title">Things I've built</h2>
      <div class="project-grid">
        @foreach ($visibleProjects as $project)
          <article class="editor-window project-card" data-reveal>
            <div class="window-bar" aria-hidden="true">
              <span class="window-dots"><i></i><i></i><i></i></span> {{ $project['file'] }}
            </div>
            <div class="project-content">
              <h3>{{ $project['name'] }}</h3>
              <p>{{ $project['description'] }}</p>
              @isset($project['roles'])
                <span class="project-role-label">My roles</span>
              @endisset
              <ul class="tag-list" role="list" aria-label="{{ isset($project['roles']) ? 'My roles' : 'Technologies' }}">
                @foreach ($project['roles'] ?? $project['stack'] as $tag)
                  <li>{{ $tag }}</li>
                @endforeach
              </ul>
              @isset($project['url'])
                <a href="{{ $project['url'] }}" class="project-link" aria-label="View {{ $project['name'] }} live">View live project <span aria-hidden="true">&#8599;</span></a>
              @else
                <a href="#contact" class="project-link" aria-label="Ask about {{ $project['name'] }}">Ask about this project <span aria-hidden="true">&#8599;</span></a>
              @endisset
            </div>
          </article>
        @endforeach
      </div>
    </section>

    <section id="skills" class="shell section-space" aria-labelledby="skills-title">
      <h2 id="skills-title" class="section-title">What I work with</h2>
      <div class="detail-grid">
        <div class="editor-window terminal" data-reveal>
          <div class="window-bar" aria-hidden="true"><span class="window-dots"><i></i><i></i><i></i></span> ~/dianna</div>
          <div class="terminal-content">
            <p class="terminal-command" aria-hidden="true">$ skills --list</p>
            @foreach ($skillGroups as $category => $technologies)
              <p data-terminal-line><span class="terminal-key">{{ strtolower($category) }}</span> <span>{{ implode(' · ', $technologies) }}</span></p>
            @endforeach
            <p class="terminal-command mt-4" aria-hidden="true">$ status --now</p>
            <p class="text-signal" data-terminal-line>Available for work · Manila, PH</p>
          </div>
        </div>
        <div class="skill-groups" data-reveal>
          @foreach ($skillGroups as $category => $technologies)
            <div class="skill-group">
              <h3>{{ $category }}</h3>
              <div class="skill-rail" aria-hidden="true">
                @foreach ($technologies as $tool)
                  <span></span>
                @endforeach
              </div>
              <p>{{ implode(' · ', $technologies) }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <section id="about" class="shell section-space" aria-labelledby="about-title">
      <h2 id="about-title" class="section-title">A little about me</h2>
      <div class="detail-grid">
        <div class="editor-window terminal" data-reveal>
          <div class="window-bar" aria-hidden="true"><span class="window-dots"><i></i><i></i><i></i></span> about.json</div>
          <pre class="terminal-content bio-code"><code>{
  <span class="terminal-key">"name"</span>: <span class="text-signal">"Dianna Rain Romero"</span>,
  <span class="terminal-key">"role"</span>: <span class="text-signal">"Web developer"</span>,
  <span class="terminal-key">"location"</span>: <span class="text-signal">"Manila, PH"</span>,
  <span class="terminal-key">"status"</span>: <span class="text-signal">"Open to work"</span>
}</code></pre>
        </div>
        <div data-reveal>
          <div class="bio-copy">
            <p>I'm a fourth-year Bachelor of Science in Information Technology student at the Polytechnic University of the Philippines – Taguig Campus, with a passion for web development and software quality assurance. I enjoy building functional, user-friendly web applications and exploring ways to make digital experiences better through clean design, thoughtful development, and testing.</p>
            <p>Outside of coding, I enjoy exploring new ideas, learning new technologies, and finding inspiration in everyday experiences.</p>
          </div>
          <dl class="stats">
            <div><dt>Projects featured</dt><dd>{{ count($visibleProjects) }}</dd></div>
            <div><dt>Technologies</dt><dd>{{ array_sum(array_map('count', $skillGroups)) }}</dd></div>
            <div><dt>Year of study</dt><dd>4th</dd></div>
          </dl>
        </div>
      </div>
    </section>

    <section id="contact" class="shell section-space contact" aria-labelledby="contact-title">
      <h2 id="contact-title" class="section-title">Let’s build something together</h2>
      <p>Always curious. Always creating. Open to what's next.</p>
      @if (session('contact_sent'))
        <p class="contact-status" role="status">{{ session('contact_sent') }}</p>
      @endif
      <button type="button" class="mail-panel" data-open-compose aria-haspopup="dialog" aria-controls="contact-compose">
        <span class="mail-address"><span aria-hidden="true">&gt;</span> {{ $email ?? 'Write a message' }}</span>
        <span class="compose-label" aria-hidden="true">Compose</span>
      </button>
      <dialog id="contact-compose" class="compose-dialog" aria-labelledby="compose-title" @if ($errors->contact->any()) data-reopen @endif>
        <form class="compose-form" action="{{ route('portfolio.contact') }}" method="POST">
          @csrf
          <div class="compose-header">
            <h3 id="compose-title">New message</h3>
            <button type="button" class="compose-close" data-close-compose aria-label="Close message composer">&times;</button>
          </div>
          @if ($email)
            <p class="compose-hint">To {{ $email }}</p>
          @endif
          @error('delivery', 'contact')
            <p class="form-error" role="alert">{{ $message }}</p>
          @enderror
          <div class="compose-senders">
            <label for="contact-name">Your name
              <input id="contact-name" name="name" type="text" autocomplete="name" maxlength="120" value="{{ old('name') }}" required autofocus>
              @error('name', 'contact') <span class="form-error">{{ $message }}</span> @enderror
            </label>
            <label for="contact-email">Your email
              <input id="contact-email" name="email" type="email" autocomplete="email" maxlength="254" value="{{ old('email') }}" required>
              @error('email', 'contact') <span class="form-error">{{ $message }}</span> @enderror
            </label>
          </div>
          <label for="contact-subject">Subject
            <input id="contact-subject" name="subject" type="text" maxlength="150" value="{{ old('subject') }}" required>
            @error('subject', 'contact') <span class="form-error">{{ $message }}</span> @enderror
          </label>
          <label for="contact-message">Message
            <textarea id="contact-message" name="message" rows="5" maxlength="5000" required>{{ old('message') }}</textarea>
            @error('message', 'contact') <span class="form-error">{{ $message }}</span> @enderror
          </label>
          <div class="compose-actions">
            <button class="button button-gradient" type="submit">Send message</button>
            @if ($email)
              <button type="button" data-copy-email="{{ $email }}" hidden>Copy address</button>
            @endif
          </div>
          @if ($email)
            <p class="copy-feedback" data-copy-feedback role="status"></p>
          @endif
        </form>
      </dialog>
    </section>
  </main>

  <footer class="site-footer">
    <div class="shell">&copy; {{ date('Y') }} Dianna Rain Romero <span aria-hidden="true">·</span> Built in Manila</div>
  </footer>
</body>
</html>

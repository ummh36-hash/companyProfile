<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>IDNweb - Web, Mobile App &amp; Hosting Solutions</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <!-- Ilustrasi SVG -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
      <symbol id="rocket" viewBox="0 0 100 120">
        <path d="M50 4c20 14 26 40 20 66H30C24 44 30 18 50 4z" fill="#fff" />
        <circle cx="50" cy="38" r="10" fill="#4457ff" />
        <path d="M30 56 12 80l18-4zM70 56l18 24-18-4z" fill="#8a97ff" />
        <path d="M38 74h24l-12 34z" fill="#ffb84d" />
      </symbol>
    </defs>
  </svg>

  <!-- ===== HERO ===== -->
  <header class="hero" id="home">
    <div class="wrap" style="position:relative">
      <nav class="nav" id="nav" aria-label="Main navigation">
        <a href="#home" class="logo"><b>IDN</b> IDNweb</a>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#tentang">About</a></li>
          <li><a href="#layanan">Services</a></li>
          <li><a href="#faq">FAQ</a></li>
        </ul>
        <div class="right"><button class="btn" onclick="openChat()">Contact Us</button><button class="menu-btn"
            aria-label="Menu" onclick="document.getElementById('nav').classList.toggle('open')">☰</button></div>
      </nav>

      <div class="hero-top">
        <!-- Rocket parallax -->
        <svg class="rocket px" data-speed="0.45" viewBox="0 0 100 120" aria-hidden="true">
          <use href="#rocket" />
        </svg>

        <!-- Main hero content -->
        <div class="px" data-speed="0.18">
          <span class="pill badge">Your End-to-End Digital Partner</span>
          <h1>Your Partner for Web and Mobile Innovation</h1>
          <p class="hero-sub">
            We turn your business ideas into fast, reliable web and mobile products.</p>
          <button class="btn" onclick="openChat()">Free Consultation <span class="dot">→</span></button>
        </div>

        <!-- Floating badges -->
        <span class="tagrot px" data-speed="0.32" data-rot="-14deg" style="left:-10px;top:60%">WEB &amp; HOSTING</span>
        <span class="tagrot px" data-speed="0.25" data-rot="16deg" style="right:-10px;top:65%">MOBILE APPS</span>
      </div>
    </div>
  </header>

  <div class="light">
    <main>
      <!-- STATS -->
      <section class="band" style="padding:64px 0;--bg:linear-gradient(160deg,#070b4f,#1626c9);">
        <div class="wrap stats">
          <div><b>500+</b><span>Projects Delivered</span></div>
          <div><b>10+</b><span>Years of Experience</span></div>
          <div><b>98%</b><span>Client Satisfaction</span></div>
          <div><b>&lt;1 hr</b><span>Support Response Time</span></div>
        </div>
      </section>

      <!-- ABOUT -->
      <section class="band" id="tentang">
        <div class="wrap split">
          <div class="panel">
            <!-- Desktop Browser Frame -->
            <div class="mock-browser">
              <div class="mock-top">
                <span></span><span></span><span></span>
                <small>IDNweb-client.id</small>
              </div>
              <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80"
                alt="Custom Web Application Preview">
            </div>

            <!-- Mobile App Frame -->
            <div class="mock-phone">
              <div class="mock-notch"></div>
              <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=500&q=80"
                alt="Mobile App Preview">
            </div>

            <!-- Floating cards -->
            <div class="fl a"><i>✓</i><span>Successfully Deployed<small>Version 1.0 is now live</small></span></div>
            <div class="fl b"><span class="num">+248%</span><span>User Traffic<small>within 3 months</small></span>
            </div>
          </div>
          <div>
            <span class="pill" style="background:var(--soft);color:var(--blue);border:1px solid var(--line)">About
              Us</span>
            <h2>Clean Architecture, Built for the Long Run</h2>
            <p class="lead">We go beyond surface-level visuals. Every website, mobile app, and server setup is
              engineered
              for speed, maintainability, and real business growth.</p>
            <ul class="checks">
              <li>Clean, scalable, and well-documented codebase</li>
              <li>Fully responsive across desktop, tablet, and mobile</li>
              <li>Transparent weekly progress updates</li>
              <li>100% source code and deployment ownership</li>
            </ul>
            <button class="btn" onclick="openChat()">Discuss Your Project <span class="dot">→</span></button>
          </div>
        </div>
      </section>

      <!-- SERVICES -->
      <section class="band" id="layanan" style="--bg:#f7f8fe">
        <div class="wrap">
          <div class="head"><span class="pill">Services</span>
            <h2>Complete Digital Solutions for Your Business</h2>
            <p>From custom web platforms and mobile apps to cloud hosting and store deployment—handled by one dedicated
              team.</p>
          </div>
          <div class="works">
            <!-- Service 1: Web Development -->
            <article class="work">
              <div class="img" style="background:linear-gradient(160deg,#dfe4ff,#8190ff)">
                <div class="w-browser">
                  <div class="w-bar"><span></span><span></span><span></span></div>
                  <img
                    src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=700&q=80"
                    alt="Web Applications and Dashboards">
                </div>
              </div>
              <div class="info"><span class="pill">Web</span>
                <h3>Web Applications &amp; Dashboards</h3>
                <p>High-performance websites, e-commerce stores, and custom internal dashboards tailored to your
                  workflow.
                </p>
              </div>
            </article>

            <!-- Service 2: Mobile App Development -->
            <article class="work">
              <div class="img"
                style="background:linear-gradient(160deg,#e4dcff,#9a86ff);display:flex;justify-content:center">
                <div class="w-phone">
                  <div class="w-notch"></div>
                  <img
                    src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=400&q=80"
                    alt="iOS and Android Mobile Apps">
                </div>
              </div>
              <div class="info"><span class="pill">Mobile</span>
                <h3>iOS &amp; Android Mobile Apps</h3>
                <p>Native and cross-platform mobile applications designed for intuitive user experiences and smooth
                  performance.</p>
              </div>
            </article>

            <!-- Service 3: Hosting & Deployment -->
            <article class="work">
              <div class="img" style="background:linear-gradient(160deg,#d3f0ff,#5fa8ff)">
                <div class="w-browser">
                  <div class="w-bar"><span></span><span></span><span></span></div>
                  <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=700&q=80"
                    alt="Managed Hosting and App Deployment">
                </div>
              </div>
              <div class="info"><span class="pill">Hosting</span>
                <h3>Managed Hosting &amp; Deployment</h3>
                <p>End-to-end cloud server setup, domain configuration, and seamless publishing to Google Play &amp; App
                  Store.</p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- TESTIMONIALS -->
      <section class="band">
        <div class="wrap">
          <div class="head"><span class="pill" style="background:var(--soft)">Testimonials</span>
            <h2>What Our Clients Say</h2>
          </div>
          <div class="testi">
            <blockquote class="quote">
              <div>
                <div class="stars">★★★★★</div>
                <p style="margin-top:10px">Our booking app was delivered right on schedule and runs reliably every day.
                  The IDNweb team handled everything from UI to Play Store launch.</p>
              </div>
              <div class="who"><i>AB</i><span>Alan Baker<small>CEO, Sehat Clinic</small></span></div>
            </blockquote>
            <blockquote class="quote on">
              <div>
                <div class="stars">★★★★★</div>
                <p style="margin-top:10px">Our new web store loads significantly faster and is effortless to navigate.
                  Repeat customer orders have grown steadily since launch.</p>
              </div>
              <div class="who"><i>RP</i><span>Rina Putri<small>Founder, UrbanStyle Store</small></span></div>
            </blockquote>
            <blockquote class="quote">
              <div>
                <div class="stars">★★★★★</div>
                <p style="margin-top:10px">From wireframes to cloud deployment, the entire process was transparent.
                  Weekly progress demos gave us complete peace of mind.</p>
              </div>
              <div class="who"><i>DA</i><span>Dimas Aditya<small>Founder, SwiftLogix</small></span></div>
            </blockquote>
          </div>
        </div>
      </section>

      <!-- FAQ -->
      <section class="band" id="faq" style="--bg:#f7f8fe">
        <div class="wrap">
          <div class="head"><span class="pill">FAQ</span>
            <h2>Frequently Asked Questions</h2>
          </div>
          <div class="faq">
            <details>
              <summary>How long does it take to build a website or mobile app?</summary>
              <p>Standard websites and landing pages typically take 2–4 weeks, while custom web platforms and mobile
                apps
                take 2–4 months depending on feature complexity.</p>
            </details>
            <details>
              <summary>How much does a project cost?</summary>
              <p>Pricing depends on your project scope, features, and integrations. Reach out for a free consultation
                and a detailed, no-obligation estimate.</p>
            </details>
            <details>
              <summary>Do you handle hosting, domains, and app store publishing?</summary>
              <p>Yes. We manage cloud server setup, SSL security, domain configuration, and full submission to the
                Google Play Store and Apple App Store.</p>
            </details>
            <details>
              <summary>Will I own the source code after launch?</summary>
              <p>Absolutely. Once the project is completed, 100% of the source code, design assets, and server
                credentials belong entirely to you.</p>
            </details>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="band" id="kontak" style="padding:92px 0 0; margin-bottom: 80px;">
        <div class="wrap">
          <div class="cta">
            <h2>Have a Web or Mobile App Idea? Let’s Build It.</h2>
            <p>Tell us about your project goals via live chat. Your first consultation and estimate are completely free.
            </p>
            <button class="btn btn-light" onclick="openChat()">Chat With Us <span class="dot"
                style="background:var(--blue);color:#fff">→</span></button>
          </div>
        </div>
      </section>
    </main>

    <footer>
      <div class="wrap">
        <div class="f-grid">
          <div>
            <div class="logo"><b>N</b> IDNweb</div>
            <p style="max-width:300px">Custom web development, mobile apps, and reliable hosting solutions built to grow
              your business.</p>
          </div>
          <div><b>Services</b><a href="#layanan">Web Development</a><a href="#layanan">Mobile Apps</a><a
              href="#layanan">Hosting &amp; Deployment</a></div>
          <div><b>Company</b><a href="#tentang">About Us</a><a href="#faq">FAQ</a></div>
          <div><b>Contact</b><a href="mailto:halo@IDNweb.id">halo@IDNweb.id</a><a href="#">+62 812-0000-0000</a><a
              href="#">Jakarta, Indonesia</a></div>
        </div>
        <div class="copy"><span>© 2026 IDNweb. All rights reserved.</span><span>Privacy Policy</span></div>
      </div>
    </footer>
  </div>

  <!-- ===== CUSTOMER SERVICE CHAT ===== -->
  <button class="chat-fab" id="fab" aria-label="Chat with customer support" aria-expanded="false" aria-controls="chat"
    onclick="toggleChat()">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
      stroke-linejoin="round" aria-hidden="true">
      <path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z" />
      <path d="M9 11h6M9 14h4" /></svg>
    <span class="badge-dot" id="dot"></span>
  </button>

  <section class="chat" id="chat" role="dialog" aria-label="Customer support chat" aria-hidden="true" style="padding:0">
    <div class="chat-h">
      <div class="av">N</div>
      <div><b>Customer Support</b><small>Online · replies within minutes</small></div>
      <button class="x" aria-label="Close chat" onclick="toggleChat(false)">✕</button>
    </div>
    <div class="chat-b" id="msgs" aria-live="polite"></div>
    <div class="chips" id="chips">
      <button>Pricing estimate</button><button>Project timeline</button><button>Book a consultation</button>
    </div>
    <form class="chat-f" id="form" autocomplete="off">
      <input id="inp" type="text" placeholder="Type your message..." aria-label="Message">
      <button type="submit" aria-label="Send">➤</button>
    </form>
    <!-- Update WhatsApp number below (format: 62xxxxxxxxxx) -->
    <div class="wa">Prefer WhatsApp? <a href="https://wa.me/6281200000000" target="_blank" rel="noopener">Chat here</a>
    </div>
  </section>

 <script>
    // URL endpoint 
    const ENDPOINT_URL = '/api/chat';

    const chat = document.getElementById('chat'),
      fab = document.getElementById('fab'),
      msgs = document.getElementById('msgs'),
      inp = document.getElementById('inp'),
      dot = document.getElementById('dot'),
      form = document.getElementById('form'),
      submitBtn = form.querySelector('button[type="submit"]'),
      chips = document.getElementById('chips'),
      csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    let greeted = false;
    let isSending = false;

    function openChat() {
      toggleChat(true);
    }

    function toggleChat(force) {
      const open = typeof force === 'boolean' ? force : !chat.classList.contains('open');
      chat.classList.toggle('open', open);
      chat.setAttribute('aria-hidden', !open);
      fab.setAttribute('aria-expanded', open);
      if (open) {
        dot.style.display = 'none';
        if (!greeted) {
          greeted = true;
          botSay(
            'Halo! 👋 Ada yang bisa kami bantu terkait layanan pembuatan website, aplikasi, atau informasi lainnya?'
          );
        }
        setTimeout(() => inp.focus(), 250);
      }
    }

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') toggleChat(false);
    });

    function time() {
      return new Date().toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit'
      });
    }

    function add(text, who) {
      const d = document.createElement('div');
      d.className = 'msg ' + who;
      d.textContent = text;
      const t = document.createElement('time');
      t.textContent = time();
      d.appendChild(t);
      msgs.appendChild(d);
      msgs.scrollTop = msgs.scrollHeight;
    }

    function showTyping() {
      const ty = document.createElement('div');
      ty.className = 'msg cs typing';
      ty.innerHTML = '<i></i><i></i><i></i>';
      msgs.appendChild(ty);
      msgs.scrollTop = msgs.scrollHeight;
      return ty;
    }

    function botSay(text, delay = 450) {
      const ty = showTyping();
      setTimeout(() => {
        ty.remove();
        add(text, 'cs');
      }, delay);
    }

    async function reply(q) {
      const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      };
      if (csrfToken) {
        headers['X-CSRF-TOKEN'] = csrfToken;
      }

      const response = await fetch(ENDPOINT_URL, {
        method: 'POST',
        headers,
        body: JSON.stringify({ message: q })
      });

      const data = await response.json().catch(() => ({}));

      if (!response.ok) {
        throw new Error(data.reply || data.message || `HTTP ${response.status}`);
      }

      return data.reply || 'Maaf, tidak ada balasan dari asisten AI.';
    }

    async function send(text) {
      text = text.trim();
      if (!text || isSending) return;

      isSending = true;
      inp.disabled = true;
      submitBtn.disabled = true;

      add(text, 'me');
      if (chips) chips.style.display = 'none';

      const typingEl = showTyping();

      try {
        const aiReply = await reply(text);
        typingEl.remove();
        add(aiReply, 'cs');
      } catch (err) {
        typingEl.remove();
        add('Maaf, koneksi ke asisten AI sedang bermasalah. Silakan coba lagi.', 'cs');
        console.error('Chat error:', err);
      } finally {
        isSending = false;
        inp.disabled = false;
        submitBtn.disabled = false;
        inp.focus();
      }
    }

    form.addEventListener('submit', e => {
      e.preventDefault();
      const value = inp.value;
      inp.value = '';
      send(value);
    });

    document.querySelectorAll('#chips button').forEach(b => {
      b.addEventListener('click', () => send(b.textContent));
    });
  </script>

  <script src="parallax.js"></script>
</body>

</html>
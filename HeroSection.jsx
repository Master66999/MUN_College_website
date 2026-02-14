/**
 * PCU's MUN 2026 - Modern high-end hero section
 * React + Tailwind CSS + Framer Motion
 * Mounted via HeroSectionMount.jsx (dynamic import of framer-motion)
 */
(function () {
  'use strict';

  function HeroSection() {
    var motion = window.Motion && window.Motion.motion;
    var MotionSection = motion ? motion.section : 'section';
    var MotionDiv = motion ? motion.div : 'div';
    var MotionHeader = motion ? motion.header : 'header';
    var MotionH1 = motion ? motion.h1 : 'h1';
    var MotionP = motion ? motion.p : 'p';
    var MotionA = motion ? motion.a : 'a';

    return motion ? (
      <MotionSection
        id="home"
        className="relative min-h-screen overflow-hidden bg-[#0a0a0a] flex flex-col"
        initial={{ opacity: 0 }}
        animate={{ opacity: 1 }}
        transition={{ duration: 0.5 }}
      >
        {/* Golden radial glow with pulse */}
        <MotionDiv
          className="absolute inset-0 pointer-events-none flex items-center justify-center"
          initial={{ opacity: 0 }}
          animate={{ opacity: 1 }}
          transition={{ duration: 1, delay: 0.2 }}
          aria-hidden="true"
        >
          <MotionDiv
            className="w-[800px] h-[800px] max-w-[120vw] max-h-[120vw] rounded-full bg-[radial-gradient(circle,rgba(255,215,0,0.15)_0%,rgba(255,215,0,0.06)_40%,transparent_70%)]"
            animate={{
              scale: [1, 1.08, 1],
              opacity: [0.6, 0.85, 0.6],
            }}
            transition={{
              duration: 4,
              repeat: Infinity,
              ease: 'easeInOut',
            }}
          />
        </MotionDiv>

        {/* Glassmorphism Navbar */}
        <MotionHeader
          className="fixed top-0 left-0 right-0 z-50 px-6 py-5 md:px-8 md:py-6"
          initial={{ y: -20, opacity: 0 }}
          animate={{ y: 0, opacity: 1 }}
          transition={{ duration: 0.6, ease: [0.22, 1, 0.36, 1] }}
        >
          <div className="mx-auto max-w-7xl flex items-center justify-between rounded-2xl bg-white/[0.06] backdrop-blur-xl border border-white/[0.08] px-6 py-4 md:px-8">
            <a href="index.html#home" className="text-xl font-bold text-white tracking-tight">
              PCU's MUN <span className="text-[#FFD700]">2026</span>
            </a>
            <nav className="hidden md:flex items-center gap-8">
              <a href="index.html#about" className="text-sm font-medium text-white/80 hover:text-[#FFD700] transition-colors duration-300">
                About Us
              </a>
              <a href="index.html#committees" className="text-sm font-medium text-white/80 hover:text-[#FFD700] transition-colors duration-300">
                Committees
              </a>
              <a href="index.html#register" className="text-sm font-medium text-white/80 hover:text-[#FFD700] transition-colors duration-300">
                Resources
              </a>
            </nav>
            <a
              href="register.php"
              className="inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-[#FFD700] text-black text-sm font-semibold hover:bg-[#FFE44D] hover:shadow-[0_0_30px_rgba(255,215,0,0.3)] transition-all duration-300"
            >
              Register Now
            </a>
          </div>
        </M Header>

        {/* Hero content */}
        <div className="relative z-10 flex-1 flex flex-col items-center justify-center px-6 pt-32 pb-20 md:pt-40 md:pb-24 text-center">
          <div className="mx-auto max-w-4xl w-full space-y-8 md:space-y-10">
            {/* Badge */}
            <MotionDiv
              initial={{ y: 24, opacity: 0 }}
              animate={{ y: 0, opacity: 1 }}
              transition={{ duration: 0.6, delay: 0.3, ease: [0.22, 1, 0.36, 1] }}
            >
              <span className="inline-block px-5 py-2 rounded-full text-xs md:text-sm font-medium text-[#FFD700] border border-[#FFD700]/50 tracking-wide">
                Empowering Global Leaders
              </span>
            </MotionDiv>

            {/* Headline */}
            <MotionH1
              className="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-white leading-[1.1] tracking-tight"
              initial={{ y: 32, opacity: 0 }}
              animate={{ y: 0, opacity: 1 }}
              transition={{ duration: 0.7, delay: 0.45, ease: [0.22, 1, 0.36, 1] }}
              style={{ fontFamily: "'Inter', 'Montserrat', sans-serif" }}
            >
              The Most Prestigious Model United Nations in 2026
            </MotionH1>

            {/* Subheadline */}
            <MotionP
              className="text-lg md:text-xl text-white/70 max-w-2xl mx-auto leading-relaxed"
              initial={{ y: 24, opacity: 0 }}
              animate={{ y: 0, opacity: 1 }}
              transition={{ duration: 0.6, delay: 0.6, ease: [0.22, 1, 0.36, 1] }}
              style={{ fontFamily: "'Inter', 'Montserrat', sans-serif" }}
            >
              Join hundreds of delegates at PCU to debate, negotiate, and solve the world's most pressing challenges.
            </MotionP>

            {/* Buttons */}
            <MotionDiv
              className="flex flex-col sm:flex-row items-center justify-center gap-4 md:gap-6 pt-4"
              initial={{ y: 28, opacity: 0 }}
              animate={{ y: 0, opacity: 1 }}
              transition={{ duration: 0.6, delay: 0.75, ease: [0.22, 1, 0.36, 1] }}
            >
              <a
                href="register.php"
                className="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-full bg-[#FFD700] text-black text-base font-bold hover:bg-[#FFE44D] hover:shadow-[0_0_40px_rgba(255,215,0,0.35)] transition-all duration-300"
                style={{ fontFamily: "'Inter', 'Montserrat', sans-serif" }}
              >
                Join the Delegation
              </a>
              <a
                href="index.html#committees"
                className="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-full border-2 border-[#FFD700]/60 text-[#FFD700] text-base font-semibold bg-transparent hover:bg-[#FFD700]/10 transition-all duration-300"
                style={{ fontFamily: "'Inter', 'Montserrat', sans-serif" }}
              >
                Explore Committees
              </a>
            </MotionDiv>
          </div>
        </div>

        {/* Scroll hint */}
        <MotionA
          href="index.html#about"
          className="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-white/50 hover:text-[#FFD700]/80 transition-colors"
          initial={{ opacity: 0 }}
          animate={{ opacity: 1 }}
          transition={{ delay: 1.2, duration: 0.5 }}
          aria-label="Scroll to explore"
        >
          <span className="text-xs uppercase tracking-widest">Scroll</span>
          <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 14l-7 7m0 0l-7-7m7 7V3" />
          </svg>
        </MotionA>
      </MotionSection>
    ) : (
      <section id="home" className="relative min-h-screen overflow-hidden bg-[#0a0a0a] flex flex-col">
        <div className="absolute inset-0 pointer-events-none flex items-center justify-center">
          <div className="w-[800px] h-[800px] max-w-[120vw] max-h-[120vw] rounded-full bg-[radial-gradient(circle,rgba(255,215,0,0.15)_0%,rgba(255,215,0,0.06)_40%,transparent_70%)] animate-pulse" />
        </div>
        <header className="fixed top-0 left-0 right-0 z-50 px-6 py-5 md:px-8 md:py-6">
          <div className="mx-auto max-w-7xl flex items-center justify-between rounded-2xl bg-white/[0.06] backdrop-blur-xl border border-white/[0.08] px-6 py-4 md:px-8">
            <a href="index.html#home" className="text-xl font-bold text-white tracking-tight">PCU's MUN <span className="text-[#FFD700]">2026</span></a>
            <nav className="hidden md:flex items-center gap-8">
              <a href="index.html#about" className="text-sm font-medium text-white/80 hover:text-[#FFD700] transition-colors">About Us</a>
              <a href="index.html#committees" className="text-sm font-medium text-white/80 hover:text-[#FFD700] transition-colors">Committees</a>
              <a href="index.html#register" className="text-sm font-medium text-white/80 hover:text-[#FFD700] transition-colors">Resources</a>
            </nav>
            <a href="register.php" className="inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-[#FFD700] text-black text-sm font-semibold hover:bg-[#FFE44D] transition-all">Register Now</a>
          </div>
        </header>
        <div className="relative z-10 flex-1 flex flex-col items-center justify-center px-6 pt-32 pb-20 md:pt-40 md:pb-24 text-center">
          <div className="mx-auto max-w-4xl w-full space-y-8 md:space-y-10">
            <span className="inline-block px-5 py-2 rounded-full text-xs md:text-sm font-medium text-[#FFD700] border border-[#FFD700]/50 tracking-wide">Empowering Global Leaders</span>
            <h1 className="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-white leading-[1.1] tracking-tight" style={{ fontFamily: "'Inter', 'Montserrat', sans-serif" }}>
              The Most Prestigious Model United Nations in 2026
            </h1>
            <p className="text-lg md:text-xl text-white/70 max-w-2xl mx-auto leading-relaxed" style={{ fontFamily: "'Inter', 'Montserrat', sans-serif" }}>
              Join hundreds of delegates at PCU to debate, negotiate, and solve the world's most pressing challenges.
            </p>
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 md:gap-6 pt-4">
              <a href="register.php" className="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-full bg-[#FFD700] text-black text-base font-bold hover:bg-[#FFE44D] transition-all" style={{ fontFamily: "'Inter', 'Montserrat', sans-serif" }}>Join the Delegation</a>
              <a href="index.html#committees" className="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-full border-2 border-[#FFD700]/60 text-[#FFD700] text-base font-semibold bg-transparent hover:bg-[#FFD700]/10 transition-all" style={{ fontFamily: "'Inter', 'Montserrat', sans-serif" }}>Explore Committees</a>
            </div>
          </div>
        </div>
        <a href="index.html#about" className="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-white/50 hover:text-[#FFD700]/80 transition-colors" aria-label="Scroll to explore">
          <span className="text-xs uppercase tracking-widest">Scroll</span>
          <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
        </a>
      </section>
    );
  }

  window.HeroSection = HeroSection;

  // Load Framer Motion and mount hero (runs after DOM has #hero-root)
  import('https://esm.sh/framer-motion@11')
    .then(function (mod) {
      window.Motion = { motion: mod.motion };
      var rootEl = document.getElementById('hero-root');
      if (rootEl && window.React && window.ReactDOM) {
        var createRoot = window.ReactDOM.createRoot;
        if (createRoot) {
          createRoot(rootEl).render(React.createElement(window.HeroSection));
        } else {
          window.ReactDOM.render(React.createElement(window.HeroSection), rootEl);
        }
      }
    })
    .catch(function (err) {
      console.warn('Framer Motion failed to load, rendering hero without animations:', err);
      var rootEl = document.getElementById('hero-root');
      if (rootEl && window.React && window.ReactDOM) {
        var createRoot = window.ReactDOM.createRoot;
        if (createRoot) {
          createRoot(rootEl).render(React.createElement(window.HeroSection));
        } else {
          window.ReactDOM.render(React.createElement(window.HeroSection), rootEl);
        }
      }
    });
})();

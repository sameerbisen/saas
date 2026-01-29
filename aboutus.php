<?php include 'header.php'; ?>


        <!-- header end -->
        <!-- page-title start-->
        <div class="prt-page-title-row bg-img6">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="title-box text-center">
                            <div class="page-title-heading">
                                <h1 class="title">About Us</h1>
                            </div>
                            <!-- /.page-title-captions -->
                            <div class="breadcrumb-wrapper">
                                <span>
                           <a title="Homepage" href="index.html "><i class="ti ti-home mr-10"></i>Home</a>
                           </span>
                                <span class="prt-bread-sep">: :</span>
                                <span>About us</span>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-md-12 -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container -->
        </div>
        <!-- page-title end-->
        <!-- site-main start -->
        <div class="site-main overflow-hidden">
            <!-- about-section-start -->
            <!--<section class="prt-row about-section clearfix">-->
            <!--    <div class="container">-->
            <!--        <div class="row align-items-center">-->
            <!--            <div class="col-lg-6 m-auto	mt-0 mb-0 text-center	">-->
            <!--                <div class="prt-single-image-wrapper">-->
            <!--                    <img src="images/single-img-04.png" width="640" height="547" alt="single-img" class="img-fluid border-rad_30">-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="col-lg-6 res-991-mt-30" data-aos="fade-left" data-aos-duration="1500">-->
            <!--                <div class="section-title">-->
            <!--                    <div class="title-heading">-->
            <!--                        <h2 class="title">Empowering Businesses with Innovative SaaS Solutions</h2>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--                <div class="section-desc mb-20">-->
            <!--                    <p>At Relax Mode, we are a team of innovators, creators and problem-solvers dedicated to building powerful SaaS solutions that transform the way businesses operate. With a passion for technology and a commitment to excellence, we combine creativity with expertise to deliver scalable, secure and future-ready applications.</p>-->
            <!--                </div>-->
            <!--                <div class="row">-->
            <!--                    <div class="col-md-6 col-sm-6">-->
            <!--                        <ul>-->
            <!--                            <li>-->
            <!--                                <h3>Future-Ready SaaS Solutions</h3>-->
            <!--                            </li>-->
            <!--                            <li>-->
            <!--                                <h3>Innovation That Inspires Growth</h3>-->
            <!--                            </li>-->
            <!--                        </ul>-->
            <!--                    </div>-->
            <!--                    <div class="col-md-6 col-sm-6">-->
            <!--                        <ul>-->
            <!--                            <li>-->
            <!--                                <h3>Client-Centric Approach</h3>-->
            <!--                            </li>-->
            <!--                            <li>-->
            <!--                                <h3>Excellence in Every Step</h3>-->
            <!--                            </li>-->
            <!--                        </ul>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</section>-->
            <!-- about-section-end -->
            
            
            
<!-- about-section-start (Final merged: left tilt + right enhanced) -->
<section class="rm-about-section" aria-label="About Relax Mode">
  <style>
    :root {
      --accent: #2fb6ff;
      --accent-glow: rgba(47,182,255,0.28);
      --muted: rgba(255,255,255,0.78);
      --glass-border: rgba(255,255,255,0.06);
      --radius: 18px;
    }

    .rm-about-section {
      padding: 60px 0;
      display: flex;
      justify-content: center;
    }
    .rm-about {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      max-width: 1200px;
      width: 100%;
      align-items: center;
      padding: 0 20px;
    }

    /* ---------------- LEFT (Image Tilt + Glow) ---------------- */
    .rm-about-visual { display:flex; justify-content:center; align-items:center; perspective:1200px; }
    .rm-card {
      width:100%; max-width:640px;
      border-radius: var(--radius);
      position:relative;
      transform-style: preserve-3d;
      transition: transform .36s cubic-bezier(.2,.9,.2,1), box-shadow .36s ease;
      box-shadow: 0 18px 40px rgba(0,0,0,0.55);
      border: 1px solid var(--glass-border);
      overflow:hidden;
    }
    .rm-card::before {
      content:"";
      position:absolute;
      left:50%; top:50%;
      transform:translate(-50%,-50%);
      width:160%; height:160%;
      border-radius:50%;
      background: radial-gradient(circle at center, var(--accent-glow), transparent 45%);
      filter: blur(22px);
      pointer-events:none;
    }
    .rm-card-inner { overflow:hidden; border-radius: calc(var(--radius) - 2px); }
    .rm-img {
      display:block; width:100%; height:auto; border-radius: calc(var(--radius) - 2px);
      object-fit:cover;
      transition: transform .3s ease;
      transform-origin:center;
    }
    .rm-card:hover .rm-img { transform: scale(1.03); }

    /* ---------------- RIGHT (Content) ---------------- */
    .rm-about-content { color:#fff; }
    .rm-about-title {
      font-size: clamp(28px, 3.2vw, 42px);
      line-height: 1.1;
      font-weight: 700;
      margin-bottom: 18px;
      position: relative;
    }
    .rm-about-title::after {
      content: "";
      display: block;
      width: 80px; height: 3px;
      background: linear-gradient(90deg, var(--accent), transparent);
      margin-top: 10px;
      border-radius: 3px;
      animation: pulseGlow 3s infinite alternate;
    }
    @keyframes pulseGlow {
      from { box-shadow: 0 0 8px var(--accent-glow); }
      to   { box-shadow: 0 0 20px var(--accent); }
    }

    .rm-about-paragraph {
      color: var(--muted);
      font-size: 15.5px;
      line-height: 1.7;
      margin-bottom: 26px;
      max-width: 580px;
    }

    .rm-features {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }
    .rm-feature {
      display: flex; align-items: flex-start; gap: 12px;
      padding: 14px;
      border-radius: 14px;
      background: rgba(255,255,255,0.03);
      border: 1px solid var(--glass-border);
      box-shadow: 0 6px 18px rgba(0,0,0,0.4);
      backdrop-filter: blur(6px);
      transform: translateX(40px);
      opacity: 0;
      transition: all 0.6s cubic-bezier(.2,.9,.2,1);
    }
    .rm-feature.in { transform: translateX(0); opacity:1; }

    .rm-feature-icon {
      width:34px; height:34px; border-radius:50%;
      display:flex; align-items:center; justify-content:center;
      background: linear-gradient(135deg, var(--accent), #004b80);
      box-shadow: 0 4px 12px rgba(0,0,0,0.5);
      flex-shrink:0;
    }
    .rm-feature-icon svg { width:18px; height:18px; stroke:#fff; }

    .rm-feature h4 {
      margin:0;
      font-size:15px;
      font-weight:600;
      letter-spacing:0.3px;
    }

    @media(max-width: 992px) {
      .rm-about { grid-template-columns: 1fr; gap: 30px; }
      .rm-features { grid-template-columns: 1fr; }
    }
  </style>

  <div class="rm-about">
    <!-- LEFT -->
    <div class="rm-about-visual">
      <div class="rm-card" id="rmCard">
        <div class="rm-card-inner">
          <img src="images/single-img-04.png" alt="SaaS visual" class="rm-img" id="rmImg">
        </div>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="rm-about-content">
      <h2 class="rm-about-title">Empowering Businesses with Innovative SaaS Solutions</h2>
      <p class="rm-about-paragraph">
        At Relax Mode, we are a team of innovators, creators and problem-solvers dedicated to building powerful SaaS solutions that transform the way businesses operate. With a passion for technology and a commitment to excellence, we combine creativity with expertise to deliver scalable, secure and future-ready applications.
      </p>

      <div class="rm-features">
        <div class="rm-feature" data-delay="0">
          <div class="rm-feature-icon">
            <svg viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          <h4>Future-Ready SaaS Solutions</h4>
        </div>
        <div class="rm-feature" data-delay="1">
          <div class="rm-feature-icon">
            <svg viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          <h4>Innovation That Inspires Growth</h4>
        </div>
        <div class="rm-feature" data-delay="2">
          <div class="rm-feature-icon">
            <svg viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          <h4>Client-Centric Approach</h4>
        </div>
        <div class="rm-feature" data-delay="3">
          <div class="rm-feature-icon">
            <svg viewBox="0 0 24 24" fill="none"><path d="M20 6L9 17l-5-5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          <h4>Excellence in Every Step</h4>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Tilt + parallax effect for left image
    (function(){
      const card = document.getElementById('rmCard');
      const img = document.getElementById('rmImg');
      const supportsPointer = window.matchMedia('(pointer: fine)').matches;

      if(!card || !supportsPointer) return;

      const rect = ()=> card.getBoundingClientRect();
      let raf;

      card.addEventListener('mousemove', e=>{
        if(raf) cancelAnimationFrame(raf);
        raf = requestAnimationFrame(()=>{
          const r = rect();
          const cx = r.left + r.width/2;
          const cy = r.top + r.height/2;
          const dx = (e.clientX - cx) / (r.width/2);
          const dy = (e.clientY - cy) / (r.height/2);
          const rotateX = (dy * 5);
          const rotateY = (-dx * 6);
          card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
          img.style.transform = `translate3d(${ -dx*5 }px, ${ -dy*5 }px, 12px) scale(1.02)`;
        });
      });

      card.addEventListener('mouseleave', ()=>{
        card.style.transform = 'translateY(0)';
        img.style.transform = 'translate3d(0,0,0) scale(1)';
      });
    })();

    // Reveal features with stagger
    const fObs = new IntersectionObserver((entries)=>{
      entries.forEach((e)=>{
        if(e.isIntersecting){
          const delay = e.target.getAttribute("data-delay") || 0;
          setTimeout(()=> e.target.classList.add("in"), delay*200);
          fObs.unobserve(e.target);
        }
      });
    }, {threshold:0.1});
    document.querySelectorAll('.rm-feature').forEach(el=> fObs.observe(el));
  </script>
</section>
<!-- about-section-end -->

            

            <!-- procedure-section-2-start -->
            <!--<section class="prt-row procedure-section-2 clearfix">-->
            <!--    <div class="container">-->
            <!--        <div class="row align-items-center">-->
            <!--            <div class="col-lg-6 m-auto	mt-0 mb-0 res-991-mt-30 text-center order-2">-->
            <!--                <div class="prt-single-image-wrapper">-->
            <!--                    <img src="images/single-img-05.jpg" width="1300" height="800" alt="single-img" class="img-fluid border-rad_30">-->
            <!--                </div>-->
            <!--            </div>-->
            <!--            <div class="col-lg-6  order-1" data-aos="fade-right" data-aos-duration="1500">-->
            <!--                <div class="section-title">-->
            <!--                    <div class="title-heading">-->
            <!--                        <h2 class="title">We Are Innovators <br> in <span>Technology & Transformation</span> </h2>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--                <div class="section-desc mb-20 mt-40">-->
            <!--                    <p>We craft powerful, scalable SaaS solutions that simplify operations and accelerate growth. With a strong focus on security, performance and innovation, we deliver technology that solves real business challenges.</p>-->
            <!--                </div>-->
            <!--                <div class="row">-->
            <!--                    <div class="col-md-12">-->
            <!--                        <div class="featured-imagebox featured-imagebox-procedure style2">-->
            <!--                            <div class="prt-procedure-box-wrapper">-->
            <!--                                <div class="prt-procedure-box-content">-->
            <!--                                    <div class="prt-procedure-box-border"></div>-->
            <!--                                    <div class="prt-procedure-box-details">-->
            <!--                                        <div class="prt-box-title">-->
            <!--                                            <h3>2023 – Vision to Reality</h3>-->
            <!--                                        </div>-->
            <!--                                        <div class="prt-procedure-description">-->
            <!--                                            <p class="m-0">Born with a mission to transform how businesses harness technology.</p>-->
            <!--                                        </div>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                        <div class="featured-imagebox featured-imagebox-procedure style2">-->
            <!--                            <div class="prt-procedure-box-wrapper">-->
            <!--                                <div class="prt-procedure-box-content">-->
            <!--                                    <div class="prt-procedure-box-border"></div>-->
            <!--                                    <div class="prt-procedure-box-details">-->
            <!--                                        <div class="prt-box-title">-->
            <!--                                            <h3>2024 – Building Strong Foundations</h3>-->
            <!--                                        </div>-->
            <!--                                        <div class="prt-procedure-description">-->
            <!--                                            <p class="m-0">Launched solutions designed for seamless experience and reliability.</p>-->
            <!--                                        </div>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                        <div class="featured-imagebox featured-imagebox-procedure style2">-->
            <!--                            <div class="prt-procedure-box-wrapper">-->
            <!--                                <div class="prt-procedure-box-content">-->
            <!--                                    <div class="prt-procedure-box-border"></div>-->
            <!--                                    <div class="prt-procedure-box-details">-->
            <!--                                        <div class="prt-box-title">-->
            <!--                                            <h3>2025 – Expanding Horizons</h3>-->
            <!--                                        </div>-->
            <!--                                        <div class="prt-procedure-description">-->
            <!--                                            <p class="m-0">Innovating smarter platforms and empowering businesses to grow.</p>-->
            <!--                                        </div>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</section>-->
            <!-- procedure-section-2-end -->
            
            
            
           
<!-- procedure-section-2-start -->
<section class="prt-row procedure-section-2-modern" aria-label="Technology & Transformation">
  <style>
    :root {
      --accent: #0ea5ff;
      --muted: rgba(255,255,255,0.78);
      --line: rgba(255,255,255,0.12);
    }

    .procedure-section-2-modern {
      padding: 70px 0;
      background: transparent;
    }

    .proc-modern-inner {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      align-items: center;
    }

    /* Left Content */
    .proc-modern-content h2 {
      font-size: clamp(30px, 3vw, 48px);
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 18px;
    }

    .proc-modern-content h2 span {
      color: var(--accent);
      position: relative;
    }

    .proc-modern-content p {
      color: var(--muted);
      line-height: 1.7;
      font-size: 15.5px;
      margin-bottom: 36px;
    }

    /* Timeline */
    .timeline {
      position: relative;
      border-left: 2px solid var(--line);
      margin-left: 18px;
      padding-left: 22px;
    }

    .timeline::before {
      content: "";
      position: absolute;
      top: 0;
      bottom: 0;
      left: -2px;
      width: 2px;
      background: linear-gradient(var(--accent), transparent);
      animation: growLine 2s ease-out forwards;
    }

    @keyframes growLine {
      from { height: 0; }
      to { height: 100%; }
    }

    .timeline-item {
      margin-bottom: 34px;
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s cubic-bezier(.2,.9,.2,1);
      position: relative;
    }

    .timeline-item.in {
      opacity: 1;
      transform: translateY(0);
    }

    .timeline-dot {
      position: absolute;
      left: -33px;
      top: 2px;
      width: 16px;
      height: 16px;
      background: var(--accent);
      border-radius: 50%;
      box-shadow: 0 0 10px var(--accent);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(14,165,255,0.6); }
      70% { box-shadow: 0 0 0 12px rgba(14,165,255,0); }
      100% { box-shadow: 0 0 0 0 rgba(14,165,255,0); }
    }

    .timeline-item h3 {
      margin: 0 0 6px;
      font-size: 17px;
      font-weight: 700;
      color: #fff;
    }

    .timeline-item p {
      margin: 0;
      font-size: 14.5px;
      color: var(--muted);
      line-height: 1.6;
    }

    /* Right Image with hover tilt */
    .proc-modern-visual {
      display: flex;
      justify-content: center;
      perspective: 1000px;
    }

    .proc-modern-visual img {
      width: 100%;
      max-width: 520px;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.6);
      transition: transform 0.4s ease;
    }

    .proc-modern-visual img:hover {
      transform: scale(1.03) rotateX(3deg) rotateY(-3deg);
    }

    /* Responsive */
    @media(max-width: 992px) {
      .proc-modern-inner { grid-template-columns: 1fr; gap: 50px; }
      .proc-modern-visual { order: -1; }
    }
  </style>

  <div class="proc-modern-inner">
    <!-- Left -->
    <div class="proc-modern-content">
      <h2>We Are Innovators <br> in <span>Technology & Transformation</span></h2>
      <p>We craft powerful, scalable SaaS solutions that simplify operations and accelerate growth. With a strong focus on security, performance and innovation, we deliver technology that solves real business challenges.</p>

      <div class="timeline">
        <div class="timeline-item" data-delay="0">
          <div class="timeline-dot"></div>
          <h3>2023 – Vision to Reality</h3>
          <p>Born with a mission to transform how businesses harness technology.</p>
        </div>

        <div class="timeline-item" data-delay="1">
          <div class="timeline-dot"></div>
          <h3>2024 – Building Strong Foundations</h3>
          <p>Launched solutions designed for seamless experience and reliability.</p>
        </div>

        <div class="timeline-item" data-delay="2">
          <div class="timeline-dot"></div>
          <h3>2025 – Expanding Horizons</h3>
          <p>Innovating smarter platforms and empowering businesses to grow.</p>
        </div>
      </div>
    </div>

    <!-- Right -->
    <div class="proc-modern-visual">
      <img src="images/single-img-05.jpg" alt="single-img">
    </div>
  </div>

  <script>
    // Intersection Observer for stagger animation
    const items = document.querySelectorAll('.timeline-item');
    const io = new IntersectionObserver((entries)=>{
      entries.forEach((e)=>{
        if(e.isIntersecting){
          const delay = e.target.dataset.delay * 200;
          setTimeout(()=> e.target.classList.add('in'), delay);
          io.unobserve(e.target);
        }
      });
    }, {threshold:0.2});
    items.forEach(el=> io.observe(el));
  </script>
</section>
<!-- procedure-section-2-end -->


           
           

            
            
            <!--testimonials-section strat-->
            <!--<section class="prt-row testimonials-section clearfix">-->
            <!--    <div class="container">-->
            <!--        <div class="row">-->
            <!--            <div class="testimonials prt-right-span items-center col-lg-12">-->
            <!--                <div class=" row pr-0 slick_slider" data-slick='{"slidesToShow": 1,"slidesToScroll": 1,"arrows":false,"dots":false,"autoplay":true,"infinite":true,"responsive":[{"breakpoint":1400,"settings":{"slidesToShow":1}},{"breakpoint":1025,"settings":{"slidesToShow":1}},{"breakpoint":767,"settings":{"slidesToShow":1}}]}'>-->
            <!--                    <div class="prt-box-col-wrapper p-0">-->
                                    <!-- testimonial-avatar-main -->
            <!--                        <div class="testimonial style1">-->
            <!--                            <div class="testimonial-info-inner">-->
            <!--                                <div class="testimonial-avatar position-relative">-->
            <!--                                    <div class="testimonial-img">-->
            <!--                                        <img width="91" height="91" class="img-fluid" src="images/testimonial/testimonial-01.jpg" alt="testimonial-img">-->
            <!--                                    </div>-->
            <!--                                    <div class="testimonial-caption">-->
            <!--                                        <h3 class="testimonial-author-name">Our Mission</h3>-->
                                                    <!--<span class="testimonial-box-footer">Marketing manager</span>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                                <div class="testimonial-caption position-relative">-->
            <!--                                    <blockquote class="testimonial-text">To empower businesses through intelligent SaaS solutions that simplify complexity, drive efficiency and unlock new possibilities. We are committed to delivering secure, scalable and user-friendly platforms that not only meet today’s challenges but also prepare organizations for tomorrow’s opportunities.</blockquote>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                    <div class="prt-box-col-wrapper p-0">-->
                                    <!-- testimonial-avatar-main -->
            <!--                        <div class="testimonial style1">-->
            <!--                            <div class="testimonial-info-inner">-->
            <!--                                <div class="testimonial-avatar position-relative">-->
            <!--                                    <div class="testimonial-img">-->
            <!--                                        <img width="91" height="91" class="img-fluid" src="images/testimonial/testimonial-02.jpg" alt="testimonial-img">-->
            <!--                                    </div>-->
            <!--                                    <div class="testimonial-caption">-->
            <!--                                        <h3 class="testimonial-author-name">Our Vision</h3>-->
                                                    <!--<span class="testimonial-box-footer">CEO of business</span>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                                <div class="testimonial-caption position-relative">-->
            <!--                                    <blockquote class="testimonial-text">To be a global leader in digital transformation by shaping the future of SaaS innovation. We aspire to create technology that inspires trust, fuels growth and enables businesses of every size to thrive in a connected, data-driven world.</blockquote>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                    <div class="prt-box-col-wrapper p-0">-->
                                    <!-- testimonial-avatar-main -->
            <!--                        <div class="testimonial style1">-->
            <!--                            <div class="testimonial-info-inner">-->
            <!--                                <div class="testimonial-avatar position-relative">-->
            <!--                                    <div class="testimonial-img">-->
            <!--                                        <img width="91" height="91" class="img-fluid" src="images/testimonial/testimonial-01.jpg" alt="testimonial-img">-->
            <!--                                    </div>-->
            <!--                                    <div class="testimonial-caption">-->
            <!--                                        <h3 class="testimonial-author-name">Our Values</h3>-->
                                                    <!--<span class="testimonial-box-footer">Marketing manager</span>-->
            <!--                                    </div>-->
            <!--                                </div>-->
            <!--                                <div class="testimonial-caption position-relative">-->
            <!--                                    <blockquote class="testimonial-text">We believe in innovation, integrity and impact. Every solution we create is built with trust, transparency and a relentless drive to deliver value that lasts.</blockquote>-->
            <!--                                </div>-->
            <!--                            </div>-->
            <!--                        </div>-->
            <!--                    </div>-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</section>-->
            <!--testimonials-section END-->
            
            
    <!-- Orbital Mission / Vision / Values — pagination reduced size -->
<section class="orbital-tv" aria-label="Mission Vision Values">
  <style>
    :root{
      --accent: #2fb6ff;
      --bg-fog: rgba(255,255,255,0.02);
      --core-size: 420px;       /* desktop core width */
      --orbital-size: 520px;    /* orbit diameter */
      --badge-size: 100px;
      --anim-speed: 4200ms;     /* autoplay delay */
      --transition: 420ms;
      --text-color: rgba(255,255,255,0.95);
      --muted: rgba(255,255,255,0.78);

      /* pagination tweaks */
      --dot-size: 8px;          /* smaller dot */
      --dot-gap: 8px;           /* gap between dots */
      --arrow-size: 34px;       /* slightly smaller arrows */
    }

    /* Section container — compact vertical footprint */
    .orbital-tv {
      padding: 28px 0 18px;
      display:flex; justify-content:center;
      background: transparent;
    }
    .orbital-wrap {
      width:100%;
      max-width: 1100px;
      display:flex;
      justify-content:center;
      align-items:center;
      box-sizing: border-box;
      padding:0 18px;
    }

    /* Subtle backdrop for area */
    .orbital-stage {
      width: var(--orbital-size);
      height: var(--orbital-size);
      position: relative;
      display:flex;
      align-items:center;
      justify-content:center;
      filter: drop-shadow(0 20px 32px rgba(0,0,0,0.6));
    }

    .orbital-stage::before{
      content:"";
      position:absolute;
      width: calc(var(--core-size) + 120px);
      height: calc(var(--core-size) + 120px);
      border-radius:50%;
      background: radial-gradient(circle at center, rgba(47,182,255,0.06), rgba(0,0,0,0));
      transform: translateZ(-1px);
      pointer-events:none;
    }

    .orbital-core {
      width: var(--core-size);
      height: var(--core-size);
      border-radius: 50%;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.02));
      border: 1px solid rgba(255,255,255,0.04);
      display:flex;
      flex-direction:column;
      align-items:center;
      justify-content:center;
      padding: 28px;
      box-sizing: border-box;
      text-align:center;
      backdrop-filter: blur(6px) saturate(120%);
      -webkit-backdrop-filter: blur(6px) saturate(120%);
      transition: box-shadow var(--transition), transform var(--transition);
      transform-origin:center center;
      color: var(--text-color);
    }

    .orbital-core .title { font-weight:700; font-size:25px; margin-bottom:8px; letter-spacing:0.2px; }
    .orbital-core .underline {
      width:100px; height:3px; border-radius:8px; margin:8px auto 12px;
      background: linear-gradient(90deg,var(--accent), rgba(47,182,255,0.65));
      box-shadow: 0 6px 18px rgba(47,182,255,0.05);
    }
    .orbital-core .desc { color: var(--muted); font-size:15.5px; line-height:1.6; max-width: 100%; }

    .orbital-core.active {
      box-shadow: 0 18px 60px rgba(47,182,255,0.09), inset 0 0 40px rgba(47,182,255,0.02);
      transform: scale(1.02);
    }

    .orbital-track {
      position:absolute;
      width:100%; height:100%;
      top:0; left:0;
      transform-origin:center center;
      transition: transform var(--transition) cubic-bezier(.2,.9,.2,1);
      pointer-events:none;
    }

    .orbital-badge {
      position:absolute;
      width: var(--badge-size);
      height: var(--badge-size);
      border-radius:50%;
      display:flex; align-items:center; justify-content:center;
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.02));
      border: 1px solid rgba(255,255,255,0.04);
      box-shadow: 0 8px 20px rgba(0,0,0,0.5);
      cursor:pointer;
      pointer-events:auto;
      transition: transform .24s ease, box-shadow .24s ease, background .24s ease;
      will-change: transform;
    }
    .orbital-badge:hover {
      transform: translateY(-6px) scale(1.06);
      box-shadow: 0 18px 36px rgba(0,0,0,0.6);
      z-index: 30;
    }

    .orbital-icon {
      width:38px; height:38px; display:block; opacity:0.98;
      filter: drop-shadow(0 2px 6px rgba(0,0,0,0.5));
    }

    .orbital-label-mobile { display:none; color:var(--muted); font-size:14px; margin-top:12px; text-align:center; }

    .orbital-controls { margin-top:10px; display:flex; gap:12px; justify-content:center; align-items:center; }
    .orbital-dot {
      width: var(--dot-size);
      height: var(--dot-size);
      border-radius:50%;
      background: rgba(255,255,255,0.12);
      border:none; cursor:pointer;
      margin: 0 var(--dot-gap);
      padding:0;
      transition: transform .12s ease;
    }
    .orbital-dot.active { background: var(--accent); box-shadow: 0 0 10px rgba(47,182,255,0.12); transform: scale(1.12); }

    .orbital-arrow {
      background: rgba(255,255,255,0.03);
      border:1px solid rgba(255,255,255,0.05);
      width: var(--arrow-size);
      height: var(--arrow-size);
      border-radius:10px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      color:var(--text-color);
    }

    .orbital-arrow:hover { transform: translateY(-2px); }

    .flex-col { display:flex; flex-direction:column; align-items:center; justify-content:center; }

    @media (max-width: 900px){
      :root { --orbital-size: 360px; --core-size: 280px; --badge-size:68px; --badge-size:64px; }
      .orbital-core .desc { max-width: 78%; font-size:15px; }
    }
    @media (max-width: 520px){
      :root { --orbital-size: 300px; --core-size: 220px; --badge-size:56px; --dot-size:6px; --arrow-size:30px; --dot-gap:6px; }
      .orbital-core .desc { font-size:14px; max-width: 92%; }
      .orbital-label-mobile { display:block; }
    }

    .orbital-badge:focus { outline: 3px solid rgba(47,182,255,0.12); outline-offset:6px; border-color: rgba(47,182,255,0.14); }
    .orbital-dot:focus, .orbital-arrow:focus { outline: 2px solid rgba(47,182,255,0.12); outline-offset:4px; }

  </style>

  <div class="orbital-wrap">
    <div class="flex-col" style="width:100%; align-items:center;">
      <div class="orbital-stage" id="orbitalStage" role="group" aria-roledescription="orbital carousel">

        <div class="orbital-core" id="orbitalCore" aria-live="polite">
          <div class="title" id="orbTitle">Our Mission</div>
          <div class="underline" aria-hidden="true"></div>
          <div class="desc" id="orbDesc">To empower businesses through intelligent SaaS solutions that simplify complexity, drive efficiency and unlock new possibilities. We are committed to delivering secure, scalable and user-friendly platforms that not only meet today’s challenges but also prepare organizations for tomorrow’s opportunities.</div>
        </div>

        <div class="orbital-track" id="orbitalTrack" aria-hidden="true"></div>
      </div>

      <div class="orbital-label-mobile" id="orbMobileLabel">Mission — Vision — Values</div>

      <div class="orbital-controls" style="margin-top:16px;">
        <button class="orbital-arrow" id="orbPrev" aria-label="Previous">&#9664;</button>
        <div id="orbDots" role="tablist" aria-label="Slide navigation" style="display:flex; gap:var(--dot-gap); align-items:center;"></div>
        <button class="orbital-arrow" id="orbNext" aria-label="Next">&#9654;</button>
      </div>
    </div>
  </div>

  <script>
    (function(){
      const items = [
        { id: 'mission', title: 'Our Mission', text: 'We build secure, scalable SaaS solutions that simplify operations, accelerate growth and make data work for people — not the other way around.', svg: `<svg class="orbital-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="white" stroke-opacity="0.12" stroke-width="1.2"/><circle cx="12" cy="12" r="5" fill="white" fill-opacity="0.08"/><path d="M12 8v4h4" stroke="white" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" opacity="0.95"/></svg>`},
        { id: 'vision', title: 'Our Vision', text: 'Our vision is to shape the future of SaaS innovation—building technology that inspires trust, fuels growth, and enables businesses of all sizes to thrive.', svg: `<svg class="orbital-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" stroke="white" stroke-opacity="0.12" stroke-width="1.2"/><circle cx="12" cy="12" r="3" fill="white" fill-opacity="0.08"/></svg>`},
        { id: 'values', title: 'Our Values', text: 'We believe in innovation, integrity and impact. Every solution we create is built with trust, transparency and a relentless drive to deliver value that lasts.', svg: `<svg class="orbital-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l7 3v5c0 5-3.5 9.5-7 11-3.5-1.5-7-6-7-11V5l7-3z" stroke="white" stroke-opacity="0.12" stroke-width="1.2" fill="white" fill-opacity="0.03"/><path d="M9 12l1.8 2L15 10" stroke="white" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" opacity="0.95"/></svg>`}
      ];

      const stage = document.getElementById('orbitalStage');
      const track = document.getElementById('orbitalTrack');
      const core = document.getElementById('orbitalCore');
      const titleEl = document.getElementById('orbTitle');
      const descEl = document.getElementById('orbDesc');
      const dotsRoot = document.getElementById('orbDots');
      const prevBtn = document.getElementById('orbPrev');
      const nextBtn = document.getElementById('orbNext');

      let current = 0;
      let autoplayDelay = parseInt(getComputedStyle(document.documentElement).getPropertyValue('--anim-speed')) || 4200;
      let autoplayTimer = null;
      let paused = false;
      let rotation = 0;

      function getGeometry(){
        const stageRect = stage.getBoundingClientRect();
        const r = Math.min(stageRect.width, stageRect.height) / 2;
        return { cx: stageRect.width / 2, cy: stageRect.height / 2, r: r - (parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--badge-size')) || 84) / 2 - 8 };
      }

      function buildTrack(){
        track.innerHTML = '';
        dotsRoot.innerHTML = '';
        const geo = getGeometry();
        const count = items.length;
        for (let i=0;i<count;i++){
          const badge = document.createElement('button');
          badge.className = 'orbital-badge';
          badge.setAttribute('data-index', i);
          badge.setAttribute('aria-label', items[i].title);
          badge.setAttribute('title', items[i].title);
          badge.innerHTML = items[i].svg;
          badge.addEventListener('click', ()=> goTo(i));
          badge.addEventListener('keydown', (e)=>{ if(e.key==='Enter' || e.key===' ') { e.preventDefault(); goTo(i); }});
          track.appendChild(badge);

          const dot = document.createElement('button');
          dot.className = 'orbital-dot';
          dot.type = 'button';
          dot.setAttribute('aria-label', 'Show '+items[i].title);
          dot.dataset.index = i;
          dot.addEventListener('click', ()=> goTo(i));
          dotsRoot.appendChild(dot);
        }
        positionBadges();
      }

      function positionBadges(){
        const badges = Array.from(track.children);
        const geo = getGeometry();
        const count = badges.length;
        for (let i=0;i<count;i++){
          const angle = (360 / count) * i + rotation;
          const rad = angle * Math.PI/180;
          const x = geo.cx + geo.r * Math.cos(rad);
          const y = geo.cy + geo.r * Math.sin(rad);
          const el = badges[i];
          el.style.left = x + 'px';
          el.style.top = y + 'px';
          el.style.transform = `translate(-50%,-50%) scale(${i===current?1.06:1})`;
          el.style.zIndex = (i===current? 40 : 20);
          el.style.opacity = (i===current? 1 : 0.95);
        }
      }

      function updateUI(){
        titleEl.textContent = items[current].title;
        descEl.textContent = items[current].text;
        core.classList.add('active');
        setTimeout(()=> core.classList.remove('active'), 280);

        Array.from(dotsRoot.children).forEach((d,i)=> d.classList.toggle('active', i===current));
        rotation = - (360 / items.length) * current;
        positionBadges();
      }

      function goTo(index){
        current = (index + items.length) % items.length;
        updateUI();
        restartAutoplay();
      }
      function next(){ goTo(current + 1); }
      function prev(){ goTo(current - 1); }

      function startAutoplay(){ stopAutoplay(); autoplayTimer = setInterval(()=>{ if(!paused) next(); }, autoplayDelay); }
      function stopAutoplay(){ if(autoplayTimer){ clearInterval(autoplayTimer); autoplayTimer = null; } }
      function restartAutoplay(){ stopAutoplay(); startAutoplay(); }

      stage.addEventListener('mouseenter', ()=> paused = true);
      stage.addEventListener('mouseleave', ()=> paused = false);
      stage.addEventListener('focusin', ()=> paused = true);
      stage.addEventListener('focusout', ()=> paused = false);
      document.addEventListener('visibilitychange', ()=> paused = document.hidden);

      stage.addEventListener('keydown', (e)=>{ if(e.key === 'ArrowRight'){ next(); restartAutoplay(); } if(e.key === 'ArrowLeft'){ prev(); restartAutoplay(); }});
      prevBtn.addEventListener('click', ()=>{ prev(); restartAutoplay(); });
      nextBtn.addEventListener('click', ()=>{ next(); restartAutoplay(); });

      let resizeTimer = null;
      window.addEventListener('resize', ()=>{ clearTimeout(resizeTimer); resizeTimer = setTimeout(()=>{ buildTrack(); updateUI(); }, 120); });

      buildTrack();
      updateUI();
      startAutoplay();

      window._orbital = { goTo, next, prev, restartAutoplay, stopAutoplay };
    })();
  </script>
</section>


        </div>
        <!-- site-main start -->
        <!-- footer start -->
   <?php include 'footer.php'; ?>

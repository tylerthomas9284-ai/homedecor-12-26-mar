<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Haven Hue - Interior Design</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="container">
      <div class="header-content">
        <a href="index.html" class="logo-link">
          <div class="logo">
            <div class="logo-icon-wrapper">
              <div class="logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                  <path d="M3 12L5 10M5 10L12 3L19 10M5 10V20C5 20.5523 5.44772 21 6 21H9M19 10L21 12M19 10V20C19 20.5523 18.5523 21 18 21H15M9 21C9.55228 21 10 20.5523 10 20V16C10 15.4477 10.4477 15 11 15H13C13.5523 15 14 15.4477 14 16V20C14 20.5523 14.4477 21 15 21M9 21H15" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </div>
              <div class="logo-accent-dot"></div>
            </div>
            <div class="logo-text">
              <span class="logo-title">Haven Hue</span>
              <span class="logo-subtitle">Interior Design</span>
            </div>
          </div>
        </a>
        
        <nav class="nav">
          <a href="#services" class="nav-link">Services</a>
          <a href="#portfolio" class="nav-link">Portfolio</a>
          <a href="#pricing" class="nav-link">Pricing</a>
          <a href="#about" class="nav-link">About</a>
          <a href="#faq" class="nav-link">FAQ</a>
          <a href="#contact" class="nav-link">Contact</a>
        </nav>

        <button class="mobile-menu-btn" id="mobileMenuBtn">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-image">
      <img src="https://images.unsplash.com/photo-1669387448840-610c588f003d?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxsdXh1cnklMjBsaXZpbmclMjByb29tJTIwaW50ZXJpb3IlMjBkZXNpZ258ZW58MXx8fHwxNzcyNTM1NDEyfDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Luxury Interior Design">
    </div>
    <div class="hero-content">
      <h1 class="hero-title">Designing your dream home just became easier</h1>
      <p class="hero-subtitle">Transform your space with expert interior design</p>
      <button class="btn-primary">Get Started</button>
    </div>
  </section>

  <!-- Process Steps Section -->
  <section class="process-steps" id="services">
    <div class="container">
      <!-- Step 01 -->
      <div class="step-row">
        <div class="step-content">
          <div class="step-number">01</div>
          <h2 class="step-title">Start with our design packages</h2>
          <p class="step-description">
            Choose from curated design packages tailored to different styles and room types.
          </p>
        </div>
        <div class="step-image">
          <img src="https://images.unsplash.com/photo-1649719742478-830ba2e55b5d?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2Rlcm4lMjBiZWRyb29tJTIwaW50ZXJpb3IlMjBiZWlnZXxlbnwxfHx8fDE3NzI0ODgzOTd8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Design packages">
        </div>
      </div>

      <!-- Step 02 -->
      <div class="step-row step-row-reverse">
        <div class="step-image">
          <img src="https://images.unsplash.com/photo-1747227798754-c7bd3ad01319?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjb3p5JTIwaW50ZXJpb3IlMjBkZXNpZ24lMjB3b29kZW58ZW58MXx8fHwxNzcyNTQyNDQxfDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Designer consultation">
        </div>
        <div class="step-content">
          <div class="step-number">02</div>
          <h2 class="step-title">Share your vision with us</h2>
          <p class="step-description">
            Tell us your preferences and space details. Our designers customize every element to match your unique style.
          </p>
        </div>
      </div>

      <!-- Step 03 -->
      <div class="step-row">
        <div class="step-content">
          <div class="step-number">03</div>
          <h2 class="step-title">Shop custom pieces with delivery</h2>
          <p class="step-description">
            Browse our furniture catalog. We handle procurement and coordinate delivery to your home.
          </p>
        </div>
        <div class="step-images-grid">
          <img src="https://images.unsplash.com/photo-1612303544167-5871c2331e36?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtaW5pbWFsaXN0JTIwa2l0Y2hlbiUyMGludGVyaW9yfGVufDF8fHx8MTc3MjQzMzU5N3ww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Custom furniture">
          <img src="https://images.unsplash.com/photo-1772112334897-7e249a9ad811?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlbGVnYW50JTIwZGluaW5nJTIwcm9vbSUyMGludGVyaW9yfGVufDF8fHx8MTc3MjU0MjQ0MXww&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Delivery service">
        </div>
      </div>
    </div>
  </section>

  <!-- Interior Design Section -->
  <section class="interior-design-section" id="portfolio">
    <div class="container">
      <div class="section-header" id="pricing">
        <h2 class="section-title">Timeless interior design</h2>
        <div class="pricing-cards">
          <div class="pricing-card">
            <h3 class="pricing-title">Online</h3>
            <p class="pricing-price">$199/room</p>
            <a href="service-online.html"><button class="btn-secondary">Learn More</button></a>
          </div>
          <div class="pricing-card pricing-card-featured">
            <h3 class="pricing-title">In-Person</h3>
            <p class="pricing-price">$599/room</p>
            <a href="service-in-person.html"><button class="btn-primary">Learn More</button></a>
          </div>
        </div>
      </div>
      <div class="design-showcase">
        <img src="https://images.unsplash.com/photo-1729790478894-65397b286ac1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhdXR1bW4lMjBmbG93ZXJzJTIwdmFzZXxlbnwxfHx8fDE3NzI1NDI0NDJ8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Interior design showcase" class="showcase-image">
      </div>
    </div>
  </section>

  <!-- Best Section -->
  <section class="best-section" id="about">
    <div class="container">
      <div class="best-content">
        <div class="best-image">
          <img src="https://images.unsplash.com/photo-1593853814555-6951885ffa63?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxicmlnaHQlMjBsaXZpbmclMjByb29tJTIwd2luZG93c3xlbnwxfHx8fDE3NzI1NDI0NDF8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Beautiful living room">
        </div>
        <div class="best-text">
          <h2 class="best-title">Your vision, our expertise</h2>
          <p class="best-description">
            We blend your personal style with professional design principles to create spaces that are both beautiful and functional.
          </p>
          <button class="btn-secondary">Discover More</button>
        </div>
      </div>
    </div>
  </section>

  <!-- About Haven Hue Section -->
  <section class="about-company-section">
    <div class="container">
      <div class="section-center">
        <h2 class="section-title">About Haven Hue</h2>
        <p class="section-subtitle">Transforming houses into homes since 2015</p>
      </div>
      <div class="about-company-content">
        <div class="about-company-text">
          <h3 style="font-size: 1.75rem; margin-bottom: 1rem; color: #1f2937;">Our Story</h3>
          <p style="color: #6b7280; line-height: 1.8; margin-bottom: 1.5rem;">
            Haven Hue was founded with a simple mission: to make professional interior design accessible to everyone. What started as a small studio in New York has grown into a thriving design firm serving clients across the United States and around the world.
          </p>
          <p style="color: #6b7280; line-height: 1.8; margin-bottom: 1.5rem;">
            Our team of 50+ certified interior designers brings together diverse backgrounds in architecture, fine arts, and design. Each designer is carefully selected not just for their technical expertise, but for their ability to listen, understand, and bring your unique vision to life.
          </p>
          <p style="color: #6b7280; line-height: 1.8;">
            With over 120,000 completed projects and a 98% client satisfaction rate, we've become a trusted partner for homeowners, property developers, and businesses looking to create beautiful, functional spaces that reflect their personality and lifestyle.
          </p>
        </div>
        <div class="about-company-stats">
          <div class="stat-card">
            <div class="stat-number">120,000+</div>
            <div class="stat-label">Designs Completed</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">50+</div>
            <div class="stat-label">Expert Designers</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">98%</div>
            <div class="stat-label">Satisfaction Rate</div>
          </div>
          <div class="stat-card">
            <div class="stat-number">10+</div>
            <div class="stat-label">Years Experience</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Choose Us Section -->
  <section class="why-choose-section">
    <div class="container">
      <div class="section-center">
        <h2 class="section-title">Why Choose Haven Hue?</h2>
        <p class="section-subtitle">What makes us different</p>
      </div>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
              <path d="M2 17l10 5 10-5M2 12l10 5 10-5"></path>
            </svg>
          </div>
          <h3 class="feature-title">Professional Expertise</h3>
          <p class="feature-description">
            All our designers are certified professionals with years of experience in residential and commercial design. We stay current with the latest trends while respecting timeless design principles.
          </p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"></circle>
              <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
          </div>
          <h3 class="feature-title">Quick Turnaround</h3>
          <p class="feature-description">
            Online projects delivered in 7-10 days, in-person projects in 2-4 weeks. Need it faster? Our rush service gets you professional designs when you need them most.
          </p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
              <path d="M3 9h18M9 21V9"></path>
            </svg>
          </div>
          <h3 class="feature-title">Flexible Options</h3>
          <p class="feature-description">
            Choose from online or in-person services based on your preferences and budget. Both options include comprehensive design plans and ongoing support throughout implementation.
          </p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
          </div>
          <h3 class="feature-title">Personalized Service</h3>
          <p class="feature-description">
            Every project is unique. We take time to understand your lifestyle, preferences, and budget to create designs that truly reflect who you are and how you live.
          </p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
          </div>
          <h3 class="feature-title">Ongoing Support</h3>
          <p class="feature-description">
            Two rounds of revisions included with every package. Plus, we're here to answer questions and provide guidance even after your design is complete.
          </p>
        </div>
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2z"></path>
              <polyline points="9 11 12 14 15 10"></polyline>
            </svg>
          </div>
          <h3 class="feature-title">Satisfaction Guaranteed</h3>
          <p class="feature-description">
            With a 98% satisfaction rate and thousands of happy clients, we're confident you'll love your design. We work with you until you're completely satisfied with the results.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="testimonials-section">
    <div class="container">
      <div class="testimonials-header">
        <h2 class="section-title">Over 120,000 designs completed</h2>
        <p class="section-subtitle">Join thousands of satisfied clients who've transformed their spaces</p>
      </div>
      <div class="testimonials-grid">
        <div class="testimonial-card">
          <p class="testimonial-text">"Haven Hue transformed our living space beyond our dreams. Their attention to detail made all the difference."</p>
          <p class="testimonial-author">Sarah Mitchell</p>
          <p class="testimonial-role">Homeowner</p>
        </div>
        <div class="testimonial-card">
          <p class="testimonial-text">"The online design service was incredibly professional. Our designer understood our vision perfectly."</p>
          <p class="testimonial-author">James Chen</p>
          <p class="testimonial-role">Property Developer</p>
        </div>
        <div class="testimonial-card">
          <p class="testimonial-text">"From consultation to installation, everything was seamless. Our home finally feels like a sanctuary."</p>
          <p class="testimonial-author">Emily Rodriguez</p>
          <p class="testimonial-role">Interior Enthusiast</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Articles Section -->
  <section class="articles-section" id="articles">
    <div class="container">
      <div class="section-center">
        <h2 class="section-title">Design Inspiration & Tips</h2>
        <p class="section-subtitle">Expert advice to help you create your dream space</p>
      </div>
      <div class="articles-grid" id="articlesGrid">
        <!-- Articles will be loaded here by JavaScript -->
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="faq-section" id="faq">
    <div class="container">
      <div class="section-center">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-subtitle">Everything you need to know about our services</p>
      </div>
      <div class="faq-container">
        <div class="faq-item">
          <button class="faq-question">
            <span>What's the difference between Online and In-Person design services?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>Our Online service ($199/room) is perfect for clients who prefer remote collaboration. You'll receive a complete design plan with 3D renderings, shopping lists, and implementation guides. Our In-Person service ($599/room) includes everything in the online package plus on-site consultations, measurements, and hands-on installation support.</p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>How long does the design process typically take?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>Online design projects typically take 7-10 business days from initial consultation to final delivery. In-Person projects usually take 2-4 weeks, depending on the scope and complexity. Rush services are available for an additional fee if you need your design faster.</p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>Do you help with furniture shopping and procurement?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>Yes! Every design package includes a comprehensive shopping list with direct links to purchase items. We also offer optional procurement services where we handle all ordering, delivery coordination, and returns. This service is available for an additional 15% of the total furniture cost.</p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>What if I don't like the initial design?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>Your satisfaction is our priority. Each package includes two rounds of revisions at no extra cost. We'll work with you to refine the design until you're completely happy. Additional revision rounds are available for $99 per round.</p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>Can you work within my existing budget?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>Absolutely! During our initial consultation, we'll discuss your budget and create a design that maximizes value within your range. We source options at various price points and can adjust our recommendations to fit your financial goals without compromising on style.</p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>Do you offer services for commercial spaces?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>Yes! We design offices, retail spaces, restaurants, and other commercial properties. Commercial projects have custom pricing based on square footage and project complexity. Contact us for a personalized quote tailored to your business needs.</p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>What styles do you specialize in?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>Our talented team has experience across all design styles including modern, contemporary, traditional, Scandinavian, bohemian, industrial, coastal, farmhouse, and more. We don't push a signature style—instead, we listen to your preferences and create a design that reflects your unique personality and lifestyle.</p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>Do I need to provide measurements and photos?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>For online services, yes—we provide a detailed guide to help you measure and photograph your space accurately. For in-person services, we handle all measurements during our on-site visit. Don't worry if you're unsure how to measure; we'll guide you through the process step-by-step.</p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>Are consultations really free?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>Yes, completely free! Your initial 30-minute consultation is on us with no obligation. We'll discuss your space, style preferences, budget, and answer any questions. This helps us understand your needs and lets you get to know our team before committing to a design package.</p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>What areas do you serve for in-person consultations?</span>
            <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="faq-answer">
            <p>We currently offer in-person services throughout the continental United States. Travel fees may apply for locations outside major metropolitan areas. Our online design service is available globally, allowing us to work with clients anywhere in the world.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Get Help Section -->
  <section class="get-help-section" id="contact">
    <div class="container">
      <div class="get-help-content">
        <div class="get-help-text">
          <h2 class="section-title">Get design help today</h2>
          <p class="get-help-description">
            Our designers are ready to create the perfect space for you.
          </p>
          <div class="get-help-steps">
            <div class="help-step">
              <div class="help-step-number">1</div>
              <div class="help-step-content">
                <h3 class="help-step-title">Schedule a consultation</h3>
                <p class="help-step-description">Book a free 30-minute call</p>
              </div>
            </div>
            <div class="help-step">
              <div class="help-step-number">2</div>
              <div class="help-step-content">
                <h3 class="help-step-title">Share your vision</h3>
                <p class="help-step-description">Tell us your style and budget</p>
              </div>
            </div>
            <div class="help-step">
              <div class="help-step-number">3</div>
              <div class="help-step-content">
                <h3 class="help-step-title">Receive your design</h3>
                <p class="help-step-description">Get a custom plan in one week</p>
              </div>
            </div>
          </div>
          <button class="btn-primary">Book Consultation</button>
        </div>
        <div class="get-help-image">
          <img src="https://images.unsplash.com/photo-1726091097680-5da84f593ccd?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxydXN0aWMlMjBsaXZpbmclMjByb29tJTIwd29vZGVuJTIwYmVhbXN8ZW58MXx8fHwxNzcyNTQyNDQyfDA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" alt="Consultation">
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-column">
          <div class="footer-logo">
            <a href="index.html" class="logo-link">
              <div class="logo">
                <div class="logo-icon-wrapper">
                  <div class="logo-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                      <path d="M3 12L5 10M5 10L12 3L19 10M5 10V20C5 20.5523 5.44772 21 6 21H9M19 10L21 12M19 10V20C19 20.5523 18.5523 21 18 21H15M9 21C9.55228 21 10 20.5523 10 20V16C10 15.4477 10.4477 15 11 15H13C13.5523 15 14 15.4477 14 16V20C14 20.5523 14.4477 21 15 21M9 21H15" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div class="logo-accent-dot"></div>
                </div>
                <div class="logo-text">
                  <span class="logo-title">Haven Hue</span>
                  <span class="logo-subtitle">Interior Design</span>
                </div>
              </div>
            </a>
          </div>
          <p class="footer-description">
            Creating beautiful, functional spaces that inspire and delight.
          </p>
        </div>
        <div class="footer-column">
          <h3 class="footer-heading">Services</h3>
          <ul class="footer-links">
            <li><a href="#services">Online Design</a></li>
            <li><a href="#services">In-Person Consultation</a></li>
            <li><a href="#portfolio">Portfolio</a></li>
            <li><a href="#pricing">Pricing</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h3 class="footer-heading">Company</h3>
          <ul class="footer-links">
            <li><a href="#about">About Us</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="#">Careers</a></li>
            <li><a href="#">Blog</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h3 class="footer-heading">Follow Us</h3>
          <div class="social-links">
            <a href="#" class="social-link">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
              </svg>
            </a>
            <a href="#" class="social-link">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
              </svg>
            </a>
            <a href="#" class="social-link">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
              </svg>
            </a>
          </div>
        </div>
        <div class="footer-column">
          <h3 class="footer-heading">Contact Us</h3>
          <ul class="footer-links">
            <li style="display: flex; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.75rem;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; margin-top: 2px; color: #d97706;">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
              </svg>
              <span style="color: #374151; font-size: 0.875rem; line-height: 1.5;">123 Design Avenue<br>New York, NY 10001</span>
            </li>
            <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; color: #d97706;">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
              <a href="tel:+15551234567" style="color: #374151; font-size: 0.875rem; transition: color 0.3s; font-weight: 500;">+1 (555) 123-4567</a>
            </li>
            <li style="display: flex; align-items: center; gap: 0.5rem;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink: 0; color: #d97706;">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
              </svg>
              <a href="mailto:hello@havenhue.com" style="color: #374151; font-size: 0.875rem; transition: color 0.3s; font-weight: 500;">hello@havenhue.com</a>
            </li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p style="margin-bottom: 1rem;">
          <a href="terms-and-conditions.html" style="color: #6b7280; transition: color 0.3s;">Terms & Conditions</a> |
          <a href="privacy-policy.html" style="color: #6b7280; margin-left: 0.5rem; transition: color 0.3s;">Privacy Policy</a> |
          <a href="disclaimer.html" style="color: #6b7280; margin-left: 0.5rem; transition: color 0.3s;">Disclaimer</a>
        </p>
        <p>&copy; 2026 Haven Hue. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- Cookie Consent Banner -->
  <div class="cookie-consent" id="cookieConsent">
    <div class="cookie-consent-content">
      <div class="cookie-consent-text">
        <h3>🍪 We Value Your Privacy</h3>
        <p>
          We use cookies to enhance your browsing experience, analyze site traffic, and personalize content. 
          By clicking "Accept All", you consent to our use of cookies. 
          <a href="privacy-policy.html">Learn more in our Privacy Policy</a>.
        </p>
      </div>
      <div class="cookie-consent-buttons">
        <button class="cookie-btn cookie-btn-accept" id="acceptCookies">Accept All</button>
        <button class="cookie-btn cookie-btn-decline" id="declineCookies">Decline</button>
        <button class="cookie-btn cookie-btn-settings" id="cookieSettings">Settings</button>
      </div>
    </div>
  </div>

  <script src="articles-data.js"></script>
  <script src="script.js"></script>
</body>
</html>

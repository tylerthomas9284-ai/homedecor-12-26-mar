// Load articles on home page
function loadArticles() {
  const articlesGrid = document.getElementById('articlesGrid');
  if (!articlesGrid) return;
  
  articlesGrid.innerHTML = articlesData.map(article => `
    <a href="article-${article.id}.html" class="article-card">
      <div class="article-image-wrapper">
        <img 
          src="${article.image}" 
          alt="${article.title}"
          class="article-image"
        />
      </div>
      <div class="article-content">
        <div class="article-meta">
          <span class="article-category">${article.category}</span>
          <span>•</span>
          <span>${article.readTime}</span>
        </div>
        <h3 class="article-title">${article.title}</h3>
        <p class="article-excerpt">${article.excerpt}</p>
        <div class="article-read-more">
          <span>Read more</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </div>
      </div>
    </a>
  `).join('');
}

// FAQ accordion functionality
function initializeFAQ() {
  const faqQuestions = document.querySelectorAll('.faq-question');
  
  faqQuestions.forEach(question => {
    question.addEventListener('click', () => {
      const faqItem = question.parentElement;
      const isActive = faqItem.classList.contains('active');
      
      // Close all FAQ items
      document.querySelectorAll('.faq-item').forEach(item => {
        item.classList.remove('active');
      });
      
      // Open clicked item if it wasn't active
      if (!isActive) {
        faqItem.classList.add('active');
      }
    });
  });
}

// Handle button clicks - scroll to contact section
function initializeButtons() {
  const buttons = document.querySelectorAll('.btn-primary, .btn-secondary');
  
  buttons.forEach(button => {
    button.addEventListener('click', (e) => {
      e.preventDefault();
      const contactSection = document.getElementById('contact');
      if (contactSection) {
        contactSection.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
}

// Smooth scroll for anchor links
function initializeSmoothScroll() {
  const links = document.querySelectorAll('a[href^="#"]');
  links.forEach(link => {
    link.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href !== '#' && href.length > 1) {
        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }
    });
  });
}

// Scroll to top when clicking logo
function initializeLogoScroll() {
  const logoLinks = document.querySelectorAll('.logo-link');
  logoLinks.forEach(logo => {
    logo.addEventListener('click', (e) => {
      if (window.location.pathname.includes('index.html') || window.location.pathname === '/' || window.location.pathname.endsWith('/public/')) {
        e.preventDefault();
        window.scrollTo({
          top: 0,
          behavior: 'smooth'
        });
      }
    });
  });
}

// Mobile menu toggle
function initializeMobileMenu() {
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const nav = document.querySelector('.nav');
  
  if (mobileMenuBtn && nav) {
    mobileMenuBtn.addEventListener('click', () => {
      nav.classList.toggle('mobile-open');
      
      // Change icon between menu and close
      const svg = mobileMenuBtn.querySelector('svg');
      if (nav.classList.contains('mobile-open')) {
        svg.innerHTML = '<line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line>';
      } else {
        svg.innerHTML = '<line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line>';
      }
    });
    
    // Close menu when clicking nav links
    const navLinks = nav.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        nav.classList.remove('mobile-open');
        const svg = mobileMenuBtn.querySelector('svg');
        svg.innerHTML = '<line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line>';
      });
    });
  }
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  // Load articles if on home page
  loadArticles();
  
  // Initialize FAQ accordion
  initializeFAQ();
  
  // Initialize all buttons
  initializeButtons();
  
  // Smooth scroll for navigation
  initializeSmoothScroll();
  
  // Logo scroll to top
  initializeLogoScroll();
  
  // Mobile menu
  initializeMobileMenu();
  
  // Cookie consent
  initializeCookieConsent();
});

// Cookie Consent functionality
function initializeCookieConsent() {
  const cookieConsent = document.getElementById('cookieConsent');
  const acceptBtn = document.getElementById('acceptCookies');
  const declineBtn = document.getElementById('declineCookies');
  const settingsBtn = document.getElementById('cookieSettings');
  
  if (!cookieConsent) return;
  
  // Check if user has already made a choice
  const cookieChoice = localStorage.getItem('cookieConsent');
  
  if (!cookieChoice) {
    // Show banner after a short delay
    setTimeout(() => {
      cookieConsent.classList.add('show');
    }, 1000);
  }
  
  // Accept cookies
  if (acceptBtn) {
    acceptBtn.addEventListener('click', () => {
      localStorage.setItem('cookieConsent', 'accepted');
      localStorage.setItem('cookieConsentDate', new Date().toISOString());
      cookieConsent.classList.remove('show');
      console.log('Cookies accepted');
    });
  }
  
  // Decline cookies
  if (declineBtn) {
    declineBtn.addEventListener('click', () => {
      localStorage.setItem('cookieConsent', 'declined');
      localStorage.setItem('cookieConsentDate', new Date().toISOString());
      cookieConsent.classList.remove('show');
      console.log('Cookies declined');
    });
  }
  
  // Settings button - redirect to privacy policy
  if (settingsBtn) {
    settingsBtn.addEventListener('click', () => {
      window.location.href = 'privacy-policy.html';
    });
  }
}

// Generate article page
function generateArticlePage(articleId) {
  const article = articlesData.find(a => a.id === articleId);
  if (!article) {
    console.error('Article not found:', articleId);
    return;
  }
  
  // Update page title
  document.title = `${article.title} - Haven Hue`;
  
  // Update hero section
  const heroImage = document.getElementById('articleHeroImage');
  if (heroImage) {
    heroImage.src = article.image;
    heroImage.alt = article.title;
  }
  
  const categoryBadge = document.getElementById('articleCategory');
  if (categoryBadge) categoryBadge.textContent = article.category;
  
  const title = document.getElementById('articleTitle');
  if (title) title.textContent = article.title;
  
  const author = document.getElementById('articleAuthor');
  if (author) author.textContent = article.author;
  
  const date = document.getElementById('articleDate');
  if (date) date.textContent = article.date;
  
  const readTime = document.getElementById('articleReadTime');
  if (readTime) readTime.textContent = article.readTime;
  
  // Update intro
  const intro = document.getElementById('articleIntro');
  if (intro) intro.textContent = article.excerpt;
  
  // Update content
  const contentDiv = document.getElementById('articleContent');
  if (contentDiv) {
    contentDiv.innerHTML = article.content.map(paragraph => 
      `<p class="article-paragraph">${paragraph}</p>`
    ).join('');
  }
  
  // Load related articles
  loadRelatedArticles(article);
}

// Load related articles
function loadRelatedArticles(currentArticle) {
  const relatedGrid = document.getElementById('relatedArticlesGrid');
  if (!relatedGrid) return;
  
  const relatedArticles = articlesData
    .filter(a => a.id !== currentArticle.id && a.category === currentArticle.category)
    .slice(0, 3);
  
  if (relatedArticles.length === 0) {
    const relatedSection = document.getElementById('relatedArticlesSection');
    if (relatedSection) relatedSection.style.display = 'none';
    return;
  }
  
  relatedGrid.innerHTML = relatedArticles.map(article => `
    <a href="article-${article.id}.html" class="article-card">
      <div class="article-image-wrapper">
        <img 
          src="${article.image}" 
          alt="${article.title}"
          class="article-image"
        />
      </div>
      <div class="article-content">
        <div class="article-meta">
          <span class="article-category">${article.category}</span>
        </div>
        <h3 class="article-title">${article.title}</h3>
        <p class="article-excerpt">${article.excerpt}</p>
      </div>
    </a>
  `).join('');
}
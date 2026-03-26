# Haven Hue - Interior Design Website

A complete static website built with pure HTML, CSS, and JavaScript. No frameworks, no build tools, no dependencies!

## ✨ Features

### 🏠 Home Page
- **Hero Section** - Full-screen with call-to-action
- **3-Step Process** - Visual guide to services
- **Pricing Cards** - Online ($199/room) & In-Person ($599/room)
- **Portfolio Showcase** - Timeless interior design gallery
- **Testimonials** - Client success stories (120,000+ designs)
- **Blog Articles** - 6 comprehensive design guides
- **FAQ Section** - 10 detailed questions with accordion functionality
- **Contact Section** - Get design help today
- **Responsive Design** - Perfect on all devices

### 📝 Article Pages (6 Separate Pages)
Each article includes:
- **Hero Image** - Stunning full-width banner
- **Complete Content** - 10 in-depth paragraphs (8-9 min read)
- **Author & Date** - Professional metadata
- **Related Articles** - Smart recommendations
- **Call-to-Action** - Convert readers to clients

#### Available Articles:
1. **The Art of Minimalist Living** - Style Guide
2. **Scandinavian Design Principles** - Style Guide
3. **Creating Bohemian Vibes** - Style Guide
4. **Smart Solutions for Small Spaces** - Tips & Tricks
5. **Color Psychology in Interior Design** - Design Theory
6. **Designing Your Perfect Home Office** - Tips & Tricks

### 🎨 Interactive Elements
- ✅ **FAQ Accordion** - Smooth expand/collapse animation
- ✅ **Working Buttons** - All CTAs scroll to contact section
- ✅ **Smooth Scrolling** - Navigation links glide smoothly
- ✅ **Mobile Menu** - Hamburger menu for small screens
- ✅ **Hover Effects** - Professional micro-interactions
- ✅ **Related Articles** - Dynamic content loading

## 📁 File Structure

```
/public/
├── index.html                          # Home page with FAQ
├── article-minimalist-living.html      # Full article page
├── article-scandinavian-design.html    # Full article page
├── article-bohemian-vibes.html         # Full article page
├── article-small-space-solutions.html  # Full article page
├── article-color-psychology.html       # Full article page
├── article-home-office-design.html     # Full article page
├── styles.css                          # Complete styling
├── script.js                           # All JavaScript
└── articles-data.js                    # Article content
```

## 🚀 How to Use

### Option 1: Open Directly
1. Navigate to `/public` folder
2. Double-click `index.html`
3. Browse the complete website!

### Option 2: Local Server (Recommended)

**Python:**
```bash
cd public
python -m http.server 8000
```
Visit: `http://localhost:8000`

**Node.js:**
```bash
cd public
npx serve
```

**VS Code:**
1. Install "Live Server" extension
2. Right-click `index.html`
3. Select "Open with Live Server"

## 🎯 What Works

### ✅ Fully Functional Features
- All navigation links (Services, Portfolio, Pricing, About, FAQ, Contact)
- FAQ accordion (click questions to expand/collapse)
- All buttons scroll to contact section
- Article links open separate pages with full content
- Related articles based on category
- Mobile responsive menu
- Smooth scrolling throughout
- Logo click scrolls to top

### 📱 Mobile Features
- Hamburger menu opens/closes smoothly
- All sections stack beautifully
- Touch-friendly buttons and links
- Optimized images and layout

## 🎨 Design System

### Colors
- **Primary**: `#d97706` (Amber/Orange)
- **Accent**: `#14b8a6` (Teal)
- **Background**: `#f9fafb` (Light Gray)
- **Text**: `#1f2937` (Dark Gray)
- **Secondary Text**: `#6b7280` (Medium Gray)

### Typography
- System fonts for fast loading
- Hierarchy: h1 (3rem) → h2 (2.5rem) → h3 (1.5rem)
- Body: 1rem (16px base)
- Line height: 1.6 (body), 1.2 (headings)

## 📄 Page Details

### Home Page Sections (in order):
1. **Header** - Logo + Navigation
2. **Hero** - Full-screen banner with CTA
3. **Services** - 3-step process (01, 02, 03)
4. **Portfolio** - Design showcase
5. **About** - Vision & expertise
6. **Testimonials** - Client reviews
7. **Articles** - 6 blog posts
8. **FAQ** - 10 questions (NEW!)
9. **Contact** - Get help section
10. **Footer** - Links & social media

### Article Page Structure:
1. **Header** - Navigation with back button
2. **Hero** - Full-width image with metadata
3. **Content** - 10 comprehensive paragraphs
4. **CTA** - Call-to-action box
5. **Related** - 3 similar articles
6. **Footer** - Consistent with home

## 🔧 Customization Guide

### Add New FAQ Item
Edit `/public/index.html`, add inside `<div class="faq-container">`:
```html
<div class="faq-item">
  <button class="faq-question">
    <span>Your question here?</span>
    <svg class="faq-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <polyline points="6 9 12 15 18 9"></polyline>
    </svg>
  </button>
  <div class="faq-answer">
    <p>Your answer here.</p>
  </div>
</div>
```

### Add New Article
1. Add data to `/public/articles-data.js`:
```javascript
{
  id: "your-article-id",
  title: "Your Article Title",
  excerpt: "Short description",
  content: ["Paragraph 1", "Paragraph 2", ...],
  image: "https://images.unsplash.com/...",
  author: "Author Name",
  date: "March 3, 2026",
  category: "Category Name",
  readTime: "X min read"
}
```

2. Create `/public/article-your-article-id.html` (copy from template)

### Change Colors
Edit `/public/styles.css`:
- Find `#d97706` (primary color) and replace
- Find `#14b8a6` (accent color) and replace

### Modify Content
- **Hero text**: Edit `index.html` line ~58-60
- **Pricing**: Edit `index.html` line ~138-155
- **Testimonials**: Edit `index.html` line ~186-210

## 🌐 Deployment

### GitHub Pages
```bash
git add public/*
git commit -m "Deploy Haven Hue"
git push origin main
```
Enable GitHub Pages in repo settings → Pages → main branch

### Netlify
1. Drag `/public` folder to netlify.com/drop
2. Site live in seconds!

### Any Host (FTP)
1. Upload all files from `/public` folder
2. Ensure `index.html` is in root
3. Done!

## 🐛 Troubleshooting

**FAQ not working?**
- Check console for JavaScript errors
- Ensure `script.js` loads after HTML

**Buttons not scrolling?**
- Verify contact section has `id="contact"`
- Check smooth scroll is enabled in browser

**Mobile menu not opening?**
- Clear browser cache
- Check viewport meta tag in HTML

**Articles not loading?**
- Verify `articles-data.js` loads first
- Check browser console for errors

## 📊 Performance

- **No Build Step** - Edit and reload instantly
- **No Dependencies** - No npm, no package.json
- **Fast Loading** - Optimized images from Unsplash
- **SEO Friendly** - Semantic HTML structure
- **Accessible** - ARIA labels and semantic tags

## 💡 Tips

- All images from Unsplash (free, high-quality)
- Buttons scroll to contact for lead capture
- FAQ accordion improves user engagement
- Related articles keep visitors on site
- Mobile menu works on touch devices

## 📝 Browser Support

- ✅ Chrome/Edge (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Mobile browsers (iOS/Android)

## 🎓 Learning Resource

Perfect for:
- Learning HTML/CSS/JS fundamentals
- Understanding responsive design
- Studying website structure
- Portfolio project example

## 📄 License

Free to use for personal and commercial projects.

---

**Haven Hue** - *Creating beautiful, functional spaces that inspire and delight.*

Built with ❤️ using pure HTML, CSS, and JavaScript.

# EduConnect - Educational Website

A fully responsive educational website with Vercel backend and Supabase database integration.

## 🚀 Features

### Frontend
- ✅ **Multi-page website** with separate pages for each section
- ✅ **Fully responsive design** for all devices
- ✅ **Modern animations** and hover effects
- ✅ **Interactive elements** with smooth transitions
- ✅ **Contact form** with validation
- ✅ **Newsletter subscription**
- ✅ **Admin panel** for managing submissions

### Backend (Vercel + Supabase)
- ✅ **Serverless API** functions
- ✅ **Supabase database** integration
- ✅ **Contact form processing**
- ✅ **Admin authentication**
- ✅ **Data management** (view, delete, export)
- ✅ **Real-time statistics**

## 📁 Project Structure

```
Fproject1/
├── index.html              # Home page
├── about.html              # About Us page
├── services.html           # Services page
├── events.html             # Events & Workshop page
├── blog.html               # Blog page
├── testimonials.html       # Testimonials page
├── contact.html            # Contact page
├── newsletter.html         # Newsletter page
├── enquiry.html            # Enquiry page
├── admin.html              # Admin dashboard
├── styles.css              # Main stylesheet
├── script.js               # Main JavaScript
├── package.json            # Dependencies
├── vercel.json             # Vercel configuration
├── api/
│   ├── contact.js          # Contact form handler
│   ├── submissions.js      # Get submissions
│   ├── delete.js           # Delete submissions
│   └── auth.js             # Admin authentication
└── README.md               # This file
```

## 🛠️ Setup Instructions

### Prerequisites
- Node.js (v18 or higher)
- Vercel CLI
- Supabase account

### Step 1: Set up Supabase

1. **Create Supabase Account**
   - Go to [supabase.com](https://supabase.com)
   - Sign up for a free account
   - Create a new project

2. **Create Database Table**
   ```sql
   CREATE TABLE contact_submissions (
     id SERIAL PRIMARY KEY,
     student_name VARCHAR(255) NOT NULL,
     student_email VARCHAR(255) NOT NULL,
     student_phone VARCHAR(50) NOT NULL,
     parents_phone VARCHAR(50) NOT NULL,
     address TEXT NOT NULL,
     class VARCHAR(100) NOT NULL,
     submission_date TIMESTAMP DEFAULT NOW()
   );
   ```

3. **Get API Keys**
   - Go to Settings > API
   - Copy your Project URL and API keys

### Step 2: Deploy to Vercel

1. **Install Vercel CLI**
   ```bash
   npm install -g vercel
   ```

2. **Login to Vercel**
   ```bash
   vercel login
   ```

3. **Set Environment Variables**
   ```bash
   vercel env add SUPABASE_URL
   vercel env add SUPABASE_ANON_KEY
   vercel env add SUPABASE_SERVICE_ROLE_KEY
   vercel env add ADMIN_USERNAME
   vercel env add ADMIN_PASSWORD
   ```

4. **Deploy**
   ```bash
   vercel --prod
   ```

### Step 3: Configure Environment Variables

In your Vercel dashboard, set these environment variables:

```
SUPABASE_URL=your_supabase_project_url
SUPABASE_ANON_KEY=your_supabase_anon_key
SUPABASE_SERVICE_ROLE_KEY=your_supabase_service_role_key
ADMIN_USERNAME=admin123
ADMIN_PASSWORD=12Admin@3
```

## 🔐 Admin Access

- **URL**: `your-domain.com/admin.html`
- **Username**: `admin123`
- **Password**: `12Admin@3`

## 📱 Pages Overview

### 1. Home Page (`index.html`)
- Hero section with call-to-action
- About us preview
- Services overview
- Events & workshops
- Blog posts
- Testimonials
- Newsletter signup
- Contact form

### 2. About Us (`about.html`)
- Company history and mission
- Team members
- Core values
- Statistics and achievements

### 3. Services (`services.html`)
- Detailed service descriptions
- Pricing packages
- Process explanation
- FAQ section
- Success stories

### 4. Events & Workshop (`events.html`)
- Upcoming events
- Workshop details
- Registration forms
- Event calendar

### 5. Blog (`blog.html`)
- Educational articles
- Tips and insights
- Industry news
- Student success stories

### 6. Testimonials (`testimonials.html`)
- Student testimonials
- Success stories
- Video testimonials
- Rating system

### 7. Contact Us (`contact.html`)
- Contact information
- Location map
- Contact form
- Office hours

### 8. Newsletter (`newsletter.html`)
- Newsletter signup
- Past newsletters
- Subscription management

### 9. Enquiry (`enquiry.html`)
- Detailed enquiry form
- Service selection
- Consultation booking

## 🎨 Design Features

### Responsive Design
- Mobile-first approach
- Breakpoints: 320px, 768px, 1024px, 1200px
- Flexible grid system
- Touch-friendly navigation

### Animations
- Fade-in effects on scroll
- Hover animations
- Smooth transitions
- Loading animations
- Typing effect for hero text

### Color Scheme
- Primary: #2563eb (Blue)
- Secondary: #10b981 (Green)
- Accent: #fbbf24 (Yellow)
- Text: #1f2937 (Dark Gray)
- Background: #f8fafc (Light Gray)

## 🔧 Customization

### Colors
Edit the CSS variables in `styles.css`:
```css
:root {
  --primary-color: #2563eb;
  --secondary-color: #10b981;
  --accent-color: #fbbf24;
  --text-color: #1f2937;
  --bg-color: #f8fafc;
}
```

### Content
- Update text content in HTML files
- Replace images with your own
- Modify contact information
- Customize services and pricing

### Styling
- Modify `styles.css` for design changes
- Add new animations in CSS
- Update responsive breakpoints

## 📊 Admin Dashboard Features

### Statistics
- Total submissions
- Today's submissions
- Unique students
- Weekly submissions

### Data Management
- View all submissions
- Delete submissions
- Export to CSV
- Search and filter

### Security
- Username/password authentication
- Session management
- Secure API endpoints

## 🚀 Performance Features

### Optimization
- Lazy loading for images
- Minified CSS and JS
- Optimized images
- Fast loading times

### SEO
- Meta tags
- Structured data
- Sitemap ready
- Mobile-friendly

## 🔒 Security

### Form Validation
- Client-side validation
- Server-side validation
- Email format checking
- Phone number validation

### API Security
- Input sanitization
- SQL injection prevention
- Rate limiting
- Error handling

## 📈 Analytics

### Built-in Tracking
- Form submissions
- Page views
- User interactions
- Conversion tracking

## 🛠️ Troubleshooting

### Common Issues

1. **Form not submitting**
   - Check API endpoints
   - Verify environment variables
   - Check browser console for errors

2. **Admin panel not loading**
   - Verify Supabase connection
   - Check API keys
   - Clear browser cache

3. **Styling issues**
   - Check CSS file loading
   - Verify responsive breakpoints
   - Clear browser cache

### Support
- Check Vercel logs for API errors
- Verify Supabase database connection
- Test API endpoints manually

## 📝 License

This project is licensed under the MIT License.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📞 Support

For support and questions:
- Email: info@educonnect.ae
- Phone: +971 4 123 4567
- Website: https://educonnect.ae

---

**Built with ❤️ for educational excellence** 
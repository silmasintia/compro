// document.addEventListener('DOMContentLoaded', function() {
//     // Smooth scrolling untuk anchor links
//     document.querySelectorAll('a[href^="#"]').forEach(anchor => {
//         anchor.addEventListener('click', function (e) {
//             e.preventDefault();
            
//             const targetId = this.getAttribute('href');
            
//             // Jika target adalah halaman yang sama
//             if (window.location.pathname === '/') {
//                 const target = document.querySelector(targetId);
//                 if (target) {
//                     window.scrollTo({
//                         top: target.offsetTop - 80, // Offset untuk navbar
//                         behavior: 'smooth'
//                     });
//                 }
//             } else {
//                 // Jika target adalah halaman berbeda, redirect ke halaman home dengan anchor
//                 window.location.href = '/' + targetId;
//             }
//         });
//     });
    
//     // Check for anchor in URL on page load
//     if (window.location.hash) {
//         const targetId = window.location.hash;
//         const target = document.querySelector(targetId);
//         if (target) {
//             setTimeout(() => {
//                 window.scrollTo({
//                     top: target.offsetTop - 80,
//                     behavior: 'smooth'
//                 });
//             }, 100);
//         }
//     }
    
//     // Testimonial Slider Functionality
//     const testimonialItems = document.querySelectorAll('.testimonial-item');
//     const dots = document.querySelectorAll('.dot');
//     const prevBtn = document.getElementById('prev-testimonial');
//     const nextBtn = document.getElementById('next-testimonial');
    
//     let currentIndex = 0;
//     let itemsPerPage = 3; // Default for desktop
    
//     // Function to calculate items per page based on screen width
//     function calculateItemsPerPage() {
//         if (window.innerWidth >= 992) {
//             return 3; // Desktop
//         } else if (window.innerWidth >= 768) {
//             return 2; // Tablet
//         } else {
//             return 1; // Mobile
//         }
//     }
    
//     // Function to update total pages
//     function updateTotalPages() {
//         itemsPerPage = calculateItemsPerPage();
//         return Math.ceil(testimonialItems.length / itemsPerPage);
//     }
    
//     // Function to show testimonials based on current index
//     function showTestimonials() {
//         const totalPages = updateTotalPages();
        
//         testimonialItems.forEach((item, index) => {
//             if (index >= currentIndex * itemsPerPage && index < (currentIndex + 1) * itemsPerPage) {
//                 item.style.display = 'block';
//             } else {
//                 item.style.display = 'none';
//             }
//         });
        
//         // Update dots
//         dots.forEach((dot, index) => {
//             if (index === currentIndex) {
//                 dot.classList.add('active');
//             } else {
//                 dot.classList.remove('active');
//             }
//         });
        
//         // Update button states
//         prevBtn.disabled = currentIndex === 0;
//         nextBtn.disabled = currentIndex >= totalPages - 1;
        
//         // Update dots visibility
//         dots.forEach((dot, index) => {
//             if (index < totalPages) {
//                 dot.style.display = 'block';
//             } else {
//                 dot.style.display = 'none';
//             }
//         });
//     }
    
//     // Initialize
//     showTestimonials();
    
//     // Previous button click
//     prevBtn.addEventListener('click', function() {
//         if (currentIndex > 0) {
//             currentIndex--;
//             showTestimonials();
//         }
//     });
    
//     // Next button click
//     nextBtn.addEventListener('click', function() {
//         const totalPages = updateTotalPages();
//         if (currentIndex < totalPages - 1) {
//             currentIndex++;
//             showTestimonials();
//         }
//     });
    
//     // Dot click
//     dots.forEach((dot, index) => {
//         dot.addEventListener('click', function() {
//             currentIndex = index;
//             showTestimonials();
//         });
//     });
    
//     // Handle responsive behavior
//     let resizeTimer;
//     window.addEventListener('resize', function() {
//         clearTimeout(resizeTimer);
//         resizeTimer = setTimeout(function() {
//             currentIndex = 0; // Reset to first page on resize
//             showTestimonials();
//         }, 250);
//     });
    
//     // FAQ Accordion
//     const faqItems = document.querySelectorAll('.faq-item');
    
//     faqItems.forEach(item => {
//         const question = item.querySelector('.faq-question');
        
//         question.addEventListener('click', () => {
//             // Close all other FAQ items
//             faqItems.forEach(otherItem => {
//                 if (otherItem !== item) {
//                     otherItem.classList.remove('active');
//                 }
//             });
            
//             // Toggle current FAQ item
//             item.classList.toggle('active');
//         });
//     });
    
//     // Theme Toggle
//     const themeToggle = document.querySelector('.theme-toggle');
//     const html = document.documentElement;
    
//     // Check for saved theme preference or default to light
//     const currentTheme = localStorage.getItem('theme') || 'light';
//     html.setAttribute('data-theme', currentTheme);
    
//     themeToggle.addEventListener('click', () => {
//         const theme = html.getAttribute('data-theme');
//         const newTheme = theme === 'light' ? 'dark' : 'light';
        
//         html.setAttribute('data-theme', newTheme);
//         localStorage.setItem('theme', newTheme);
        
//         // Update icon
//         const icon = themeToggle.querySelector('i');
//         if (newTheme === 'dark') {
//             icon.classList.remove('bi-sun');
//             icon.classList.add('bi-moon');
//         } else {
//             icon.classList.remove('bi-moon');
//             icon.classList.add('bi-sun');
//         }
//     });
    
//     // Set initial icon
//     const icon = themeToggle.querySelector('i');
//     if (currentTheme === 'dark') {
//         icon.classList.remove('bi-sun');
//         icon.classList.add('bi-moon');
//     } else {
//         icon.classList.remove('bi-moon');
//         icon.classList.add('bi-sun');
//     }
    
//     // Navbar scroll effect
//     const navbar = document.querySelector('.navbar');
    
//     window.addEventListener('scroll', () => {
//         if (window.scrollY > 50) {
//             navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
//         } else {
//             navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.03)';
//         }
//     });
    
//     // Initialize AOS
//     if (typeof AOS !== 'undefined') {
//         AOS.init({
//             duration: 800,
//             easing: 'ease-in-out',
//             once: true,
//             mirror: false
//         });
//     }
    
//     // Form validation enhancement
//     const formInputs = document.querySelectorAll('.form-input');
    
//     formInputs.forEach(input => {
//         input.addEventListener('blur', function() {
//             if (this.value.trim() === '') {
//                 this.classList.add('error');
//             } else {
//                 this.classList.remove('error');
//             }
//         });
        
//         input.addEventListener('input', function() {
//             if (this.classList.contains('error') && this.value.trim() !== '') {
//                 this.classList.remove('error');
//             }
//         });
//     });
// });
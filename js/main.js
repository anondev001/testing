class Navigation {
    constructor() {
        this.header = document.querySelector('header');
        this.mobileBtn = document.querySelector('.mobile-menu-btn');
        this.closeBtn = document.querySelector('.colse-menu-btn');
        this.offcanvas = document.querySelector('.offcanvas');
        this.overlay = document.querySelector('.offcanvas-overlay');
        this.scrollTopBtn = document.querySelector('.scroll-top');

        this.init();
    }

    init() {
        // Sticky Header & Scroll Top
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                this.header.classList.add('scrolled');
            } else {
                this.header.classList.remove('scrolled');
            }

            if (this.scrollTopBtn) {
                if (window.scrollY > 300) {
                    this.scrollTopBtn.classList.add('show');
                } else {
                    this.scrollTopBtn.classList.remove('show');
                }
            }
        });

        // Mobile Menu
        if (this.mobileBtn) {
            this.mobileBtn.addEventListener('click', () => this.openMenu());
        }

        if (this.closeBtn) {
            this.closeBtn.addEventListener('click', () => this.closeMenu());
        }

        if (this.overlay) {
            this.overlay.addEventListener('click', () => this.closeMenu());
        }

        // Scroll Top action
        if (this.scrollTopBtn) {
            this.scrollTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    }

    openMenu() {
        this.offcanvas.classList.add('active');
        this.overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    closeMenu() {
        this.offcanvas.classList.remove('active');
        this.overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new Navigation();

    // FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const header = item.querySelector('.faq-header');
        header.addEventListener('click', () => {
            const isActive = item.classList.contains('active');
            
            // Close all
            faqItems.forEach(faq => faq.classList.remove('active'));
            
            // Open clicked
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });
});

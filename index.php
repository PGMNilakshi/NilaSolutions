<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="container text-center text-lg-start">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill mb-3">
                    <i class="fas fa-rocket me-2"></i> Elevate Your Digital Presence
                </span>
                <h1>We Build <span class="text-gradient">Digital Experiences</span> That Matter.</h1>
                <p>Nila Solutions transforms your ideas into powerful, premium, and scalable web solutions. Your partner in digital innovation.</p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="#projects" class="btn btn-premium">View Our Work</a>
                    <a href="#contact" class="btn btn-outline-light rounded-pill px-4 py-2">Contact Us</a>
                </div>
            </div>
            <!-- Image is background-cover but we could add 3D element here if needed. 
                 Kept simple for now as background image does the heavy lifting -->
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="glass-card position-relative">
                   <img src="assets/images/service_web_dev.png" alt="About Us" class="img-fluid rounded-3">
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h5 class="text-secondary text-uppercase mb-2">About Nila Solutions</h5>
                <h2 class="display-5 fw-bold mb-4">Empowering Business with <span class="text-gradient">Next-Gen Tech</span></h2>
                <p class="text-muted mb-4">At Nila Solutions, we don't just write code; we architect solutions. Founded with a vision to bridge the gap between aesthetics and functionality, we are a team of passionate developers and designers dedicated to your success.</p>
                <div class="row g-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-primary bg-opacity-50 p-3 me-3">
                                <i class="fas fa-check text-secondary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Certified Experts</h6>
                                <small class="text-muted">Top-tier Talent</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-primary bg-opacity-50 p-3 me-3">
                                <i class="fas fa-clock text-secondary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">24/7 Support</h6>
                                <small class="text-muted">Always Available</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services">
    <div class="container">
        <div class="text-center mb-5 section-title">
            <h5 class="text-secondary text-uppercase">Our Services</h5>
            <h2 class="display-5 fw-bold">What We <span class="text-gradient">Offer</span></h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="glass-card h-100 text-center">
                    <div class="service-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h4>Web Development</h4>
                    <p class="text-muted">Custom websites built with modern technologies like React, PHP, and Node.js. Fast, secure, and SEO-friendly.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="glass-card h-100 text-center">
                    <div class="service-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>App Development</h4>
                    <p class="text-muted">Native and cross-platform mobile applications that provide seamless user experiences on iOS and Android.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="glass-card h-100 text-center">
                    <div class="service-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h4>UI/UX Design</h4>
                    <p class="text-muted">Intuitive and beautiful interfaces designed to maximize user engagement and satisfaction.</p>
                </div>
            </div>
             <div class="col-md-6 col-lg-4">
                <div class="glass-card h-100 text-center">
                    <div class="service-icon">
                        <i class="fas fa-search-dollar"></i>
                    </div>
                    <h4>SEO & Marketing</h4>
                    <p class="text-muted">Data-driven strategies to increase your visibility and drive organic traffic to your business.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="glass-card h-100 text-center">
                    <div class="service-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h4>E-Commerce</h4>
                    <p class="text-muted">Robust online stores with secure payment gateways and inventory management systems.</p>
                </div>
            </div>
             <div class="col-md-6 col-lg-4">
                <div class="glass-card h-100 text-center">
                    <div class="service-icon">
                        <i class="fas fa-cloud"></i>
                    </div>
                    <h4>Cloud Solutions</h4>
                    <p class="text-muted">Scalable cloud infrastructure setup and management for optimal performance.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects">
    <div class="container">
        <div class="text-center mb-5 section-title">
            <h5 class="text-secondary text-uppercase">Portfolio</h5>
            <h2 class="display-5 fw-bold">Recent <span class="text-gradient">Works</span></h2>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="glass-card p-0 overflow-hidden">
                    <div class="project-img">
                         <img src="assets/images/project_1.png" alt="Project 1">
                    </div>
                    <div class="p-4">
                        <h4>FinTech Dashboard</h4>
                        <p class="text-muted">A comprehensive financial analytics dashboard for a leading fintech startup.</p>
                       <span class="badge bg-secondary">React</span> <span class="badge bg-secondary">Node.js</span>
                    </div>
                </div>
            </div>
             <div class="col-md-6">
                <div class="glass-card p-0 overflow-hidden">
                    <div class="project-img">
                         <img src="assets/images/project_2.png" alt="Project 2">
                    </div>
                    <div class="p-4">
                        <h4>VibrantCart App</h4>
                        <p class="text-muted">A modern e-commerce mobile application with AR product preview features.</p>
                         <span class="badge bg-secondary">Flutter</span> <span class="badge bg-secondary">Firebase</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="#" class="btn btn-outline-light rounded-pill">View All Projects</a>
        </div>
    </div>
</section>

<!-- Testimonials / Stats -->
<section class="bg-dark bg-opacity-50">
     <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3 col-6">
                <h2 class="display-4 fw-bold text-gradient">150+</h2>
                <p class="text-muted">Projects Completed</p>
            </div>
            <div class="col-md-3 col-6">
                <h2 class="display-4 fw-bold text-gradient">50+</h2>
                <p class="text-muted">Happy Clients</p>
            </div>
             <div class="col-md-3 col-6">
                <h2 class="display-4 fw-bold text-gradient">5+</h2>
                <p class="text-muted">Years Experience</p>
            </div>
             <div class="col-md-3 col-6">
                <h2 class="display-4 fw-bold text-gradient">24/7</h2>
                <p class="text-muted">Support</p>
            </div>
        </div>
     </div>
</section>

<!-- Contact Section -->
<section id="contact">
     <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h5 class="text-secondary text-uppercase">Get in Touch</h5>
                <h2 class="display-5 fw-bold mb-4">Let's work <span class="text-gradient">together</span></h2>
                <p class="text-muted mb-5">Have a project in mind? We'd love to hear from you. Send us a message and we'll get back to you as soon as possible.</p>
                
                <div class="d-flex mb-4">
                    <div class="me-4 text-center" style="width: 50px;">
                        <i class="fas fa-map-marker-alt fs-3 text-secondary"></i>
                    </div>
                    <div>
                        <h5>Our Office</h5>
                        <p class="text-muted">123 Tech Park, Innovation Street, Silicon Valley, CA</p>
                    </div>
                </div>
                 <div class="d-flex mb-4">
                    <div class="me-4 text-center" style="width: 50px;">
                        <i class="fas fa-envelope fs-3 text-secondary"></i>
                    </div>
                    <div>
                        <h5>Email Us</h5>
                        <p class="text-muted">hello@nilasolutions.com</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="glass-card">
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Your Name">
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="Your Email">
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Subject">
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" rows="5" placeholder="Message"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-premium w-100">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
     </div>
</section>

<?php include 'includes/footer.php'; ?>

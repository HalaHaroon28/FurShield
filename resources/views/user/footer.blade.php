<style>
    footer {
        background: #0A192F;
        color: white;
        padding: 50px 20px;
        font-size: 0.95rem;
    }
    footer h5 {
        font-family: 'Montserrat', sans-serif;
        color: var(--accent-light-blue);
        font-weight: 700;
        margin-bottom: 1.8rem;
    }
    footer p {
        color: var(--text-light);
        margin-bottom: 1.2rem;
    }
    footer a {
        color: var(--text-light);
        text-decoration: none;
        transition: var(--transition);
    }
    footer a:hover {
        color: var(--accent-light-blue);
        text-decoration: underline;
    }
    .social-icons a {
        color: var(--text-light);
        font-size: 1.6rem;
        margin-right: 1.5rem;
        transition: var(--transition);
    }
    .social-icons a:hover {
        color: var(--accent-light-blue);
        transform: translateY(-3px);
    }
    .footer-bottom {
        background-color: var(--primary-navy);
        padding: 1.2rem 0;
        color: var(--text-light);
        font-size: 0.85rem;
    }
    .whatsapp-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #25D366;
        color: white;
        border-radius: 50%;
        padding: 20px;
        font-size: 28px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        transition: var(--transition);
        z-index: 1000;
    }
    .whatsapp-btn:hover {
        transform: scale(1.15) rotate(10deg);
        background-color: #128C7E;
    }
</style>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <h5>About Furshield</h5>
                <p>We are dedicated to providing the best health and wellness solutions for your beloved pets. Our mission is to make pet ownership easier and more joyful.</p>
            </div>
            <div class="col-lg-2 col-md-3 col-6 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('user.index')}}">Home</a></li>
                    <li><a href="{{ route('user.aboutus') }}">About Us</a></li>
                    <li><a href="{{ route('user.products') }}">Our Products</a></li>
                    <li><a href="{{ route('user.contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-3 col-6 mb-4">
                <h5>Features</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('user.adopt-pets') }}">My Pets</a></li>
                    <li><a href="#">Health Records</a></li>
                    {{-- <li><a href="#">Products</a></li> --}}
                    <li><a href="{{ route('user.appointments') }}">Appointments</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <h5>Contact Us</h5>
                <p><i class="fas fa-map-marker-alt me-2"></i>123 Pet Street, Animal City, PC 45678</p>
                <p><i class="fas fa-envelope me-2"></i>info@furshield.com</p>
                <p><i class="fas fa-phone me-2"></i>(123) 456-7890</p>
                <div class="social-icons mt-3 d-flex justify-content-start">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom text-center">
        <div class="container">
            <p class="mb-0">&copy; <span id="year"></span> Furshield. All Rights Reserved.</p>
        </div>
    </div>
</footer>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('year').textContent = new Date().getFullYear();
    });
</script>
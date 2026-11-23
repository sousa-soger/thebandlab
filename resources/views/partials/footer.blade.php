<footer class="site-footer">
    <div class="shell footer-grid">
        <section class="footer-intro">
            <a class="wordmark wordmark-footer" href="{{ route('home') }}">
                <span>TBL</span>
                <small>The Band Lab</small>
            </a>
            <p>Music education grows when a community makes room for people to learn, rehearse, perform, and contribute.</p>
        </section>

        <section class="footer-newsletter" aria-labelledby="newsletter-heading">
            <h2 id="newsletter-heading">Keep up with the Labs.</h2>
            <livewire:newsletter-form />
        </section>
    </div>

    <div class="shell footer-bottom">
        <div class="footer-links">
            <a href="{{ route('privacy') }}">Privacy</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a href="{{ route('faqs') }}">FAQs</a>
            <a href="https://instagram.com/thebandlabkch" rel="noreferrer">Instagram</a>
            <a href="https://facebook.com/thebandlabkch" rel="noreferrer">Facebook</a>
        </div>
        <p>All rights reserved &copy; The Band Lab {{ now()->year }}</p>
    </div>
</footer>

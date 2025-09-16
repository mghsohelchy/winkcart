<footer class="site-footer mt-5 pt-5">
  <div class="container pb-4">
    <div class="row">
      <div class="col-sm-6 col-lg-4 mb-4">
        <h5 class="footer-brand">Wink<span>cart</span></h5>
        <p class="text-muted small mb-0">
          A modern Laravel e-commerce demo. Secure, responsive, and easy to extend.
        </p>
      </div>
      <div class="col-sm-6 col-lg-2 mb-4">
        <h6 class="text-uppercase">Company</h6>
        <ul class="list-unstyled">
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>
      <div class="col-sm-6 col-lg-3 mb-4">
        <h6 class="text-uppercase">Help</h6>
        <ul class="list-unstyled">
          <li><a href="#">Customer Support</a></li>
          <li><a href="#">Shipping & Returns</a></li>
          <li><a href="#">FAQs</a></li>
        </ul>
      </div>
      <div class="col-sm-6 col-lg-3 mb-4">
        <h6 class="text-uppercase">Legal</h6>
        <ul class="list-unstyled">
          <li><a href="#">Terms</a></li>
          <li><a href="#">Privacy</a></li>
          <li><a href="#">Refund Policy</a></li>
        </ul>
      </div>
    </div>
    <hr>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center py-3">
      <small class="text-muted">© {{ date('Y') }} Winkcart. All rights reserved.</small>
      <small class="text-muted">Built with Laravel & Jetstream</small>
    </div>
  </div>
</footer>

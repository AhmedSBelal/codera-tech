<footer class="footer footer-transparent d-print-none">
  <div class="container-xl">
    <div class="row text-center align-items-center flex-row-reverse">
      <div class="col-lg-auto ms-lg-auto">
        <nav aria-label="Footer">
          <ul class="list-inline list-inline-dots mb-0">
            <li class="list-inline-item">
              <a href="mailto:support@coderatech.com" class="link-secondary">
                <x-icon name="mail" class="icon icon-inline me-1" />
                {{ __('dashboard.footer.support') }}
              </a>
            </li>
            <li class="list-inline-item">
              <a href="#" class="link-secondary">
                <x-icon name="book" class="icon icon-inline me-1" />
                {{ __('dashboard.footer.documentation') }}
              </a>
            </li>
            <li class="list-inline-item">
              <a href="#" class="link-secondary">
                <x-icon name="shield" class="icon icon-inline me-1" />
                {{ __('dashboard.footer.privacy_policy') }}
              </a>
            </li>
          </ul>
        </nav>
      </div>
      <div class="col-12 col-lg-auto mt-3 mt-lg-0">
        <ul class="list-inline list-inline-dots mb-0">
          <li class="list-inline-item">
            Copyright &copy; 2025
            <a href="#" class="link-secondary">Codera Tech</a>. 
            {{ __('dashboard.footer.all_rights_reserved') }}
          </li>
          <li class="list-inline-item">
            <span class="text-muted">v1.0.0</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</footer>
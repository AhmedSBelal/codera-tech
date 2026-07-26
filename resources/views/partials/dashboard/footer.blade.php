{{-- <footer class="footer footer-transparent d-print-none">
  <div class="container-xl">
    <div class="row text-center align-items-center flex-row-reverse">
      <div class="col-lg-auto ms-lg-auto">
        <nav aria-label="Footer">
          <ul class="list-inline list-inline-dots mb-0">
            <li class="list-inline-item"><a href="https://docs.tabler.io" target="_blank" class="link-secondary" rel="noopener">Documentation</a></li>
            <li class="list-inline-item"><a href="./license.html" class="link-secondary">License</a></li>
            <li class="list-inline-item">
              <a href="https://github.com/tabler/tabler" target="_blank" class="link-secondary" rel="noopener">Source code</a>
            </li>
            <li class="list-inline-item">
              <a href="https://github.com/sponsors/codecalm" target="_blank" class="link-secondary" rel="noopener">
                <!-- Download SVG icon from http://tabler.io/icons/icon/heart -->
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                  focusable="false"
                  class="icon text-pink icon-inline icon-4"
                >
                  <path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" />
                </svg>
                Sponsor
              </a>
            </li>
          </ul>
        </nav>
      </div>
      <div class="col-12 col-lg-auto mt-3 mt-lg-0">
        <ul class="list-inline list-inline-dots mb-0">
          <li class="list-inline-item">
            Copyright &copy; 2025
            <a href="." class="link-secondary">Tabler</a>. All rights reserved.
          </li>
          <li class="list-inline-item">
            <a href="./changelog.html" class="link-secondary" rel="noopener"> v1.4.0 </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</footer> --}}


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
  
  <style>
      /* -----------------------------------
   PREMIUM DARK-BROWN FOOTER DESIGN
------------------------------------*/
footer.footer {
  background: #1e1e2f !important;
  padding: 15px 0;
  border-top: 1px solid rgba(255,255,255,0.15);
  box-shadow: 0 -4px 15px rgba(0,0,0,0.4);
}

/* Footer Text */
footer.footer span {
  color: #f5e6d3 !important;  /* soft gold */
  font-size: 15px;
  font-weight: 500;
  letter-spacing: 0.3px;
}

/* Hover Glow */
footer.footer span:hover {
  color: #ffffff !important;
  text-shadow: 0 0 10px rgba(255,255,255,0.4);
  cursor: default;
}

/* Center Footer Content */
footer.footer .credits {
  display: flex;
  justify-content: flex-end;
  width: 100%;
}

  </style>
  
  <footer class="footer footer-black  footer-white ">
        <div class="container-fluid">
          <div class="row">
        
            <div class="credits ml-auto">
              <span class="copyright">
                © <script>
                  document.write(new Date().getFullYear())
                </script> Veerangna Chess Acadamy
              </span>
            </div>
          </div>
        </div>
      </footer>
        <!--   Core JS Files   -->
  <script src="{{asset('assets/js/core/jquery.min.js')}}"></script>
  <script src="{{asset('assets/js/core/popper.min.js')}}"></script>
  <script src="{{asset('assets/js/core/bootstrap.min.js')}}"></script>
  <script src="{{asset('assets/js/plugins/perfect-scrollbar.jquery.min.js')}}"></script>

  <script src="{{asset('assets/js/plugins/chartjs.min.js')}}"></script>
  <!--  Notifications Plugin    -->
  <script src="{{asset('assets/js/plugins/bootstrap-notify.js')}}"></script>
  <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
   <!-- <script src="https://cdn.jsdelivr.net/npm/perfect-scrollbar@1.5.5/dist/perfect-scrollbar.min.js"></script> -->
  <!-- <script src="{{asset('assets/js/paper-dashboard.min.js?v=2.0.1')}}" type="text/javascript"></script>
  Paper Dashboard DEMO methods, don't include it in your project! -->
  <!--<script src="{{asset('assets/demo/demo.js')}}"></script>-->

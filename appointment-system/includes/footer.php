</main>
  </div>
</div>

<!-- ========================================== -->
<!-- الفوتر العصري المدمج والمتناسق مع التصميم -->
<!-- ========================================== -->
<footer style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 25px 0; font-family: sans-serif; margin-left: auto; width: calc(100% - 260px); position: relative; box-sizing: border-box;">
    <div style="max-width: 1400px; margin: 0 auto; padding: 0 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        
        <!-- الجهة اليسرى: حقوق الحفظ -->
        <div style="color: #64748b; font-size: 13px; font-weight: 500;">
            &copy; <?= date('Y') ?> <span style="color: #1e293b; font-weight: 600;"><?= e(get_setting('clinic_name', APP_NAME)) ?></span>. All rights reserved.
        </div>
        
        <!-- الجهة اليمنى: تفاصيل النظام والحالة -->
        <div style="display: flex; gap: 20px; align-items: center;">
            <div style="font-size: 13px; color: #64748b; background: #ffffff; padding: 6px 14px; border-radius: 30px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 8px;">
                <span style="display: inline-block; width: 8px; height: 8px; background-color: #10b981; border-radius: 50%;"></span>
                System Status: <span style="color: #10b981; font-weight: 600;">Active</span>
            </div>
        </div>
        
    </div>
</footer>

<!-- تحسين الـ CSS لضمان عدم تداخل الفوتر مع محتوى الشاشة -->
<style>
    @media (max-width: 992px) {
        footer {
            width: 100% !important;
            padding: 20px !important;
        }
    }
</style>

<!-- Toast container -->
<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:2050;"></div>

<!-- Global confirmation modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:16px;border:none;">
      <div class="modal-header border-0">
        <h5 class="modal-title font-display"><i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>Please confirm</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="confirmModalBody">Are you sure you want to proceed?</div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary text-white" id="confirmModalAccept">Yes, continue</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap 5 bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<!-- App scripts -->
<script src="<?= e(APP_URL) ?>/assets/js/main.js"></script>
<script src="<?= e(APP_URL) ?>/assets/js/validation.js"></script>
<?php if (!empty($extraScripts)) { echo $extraScripts; } ?>
</body>
</html>
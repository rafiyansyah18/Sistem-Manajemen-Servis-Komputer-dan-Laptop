</main>
    <footer class="main-footer no-print">
      <div><strong>ServisKomp Pro</strong> &mdash; Sistem Informasi Manajemen Servis Komputer &amp; Laptop.</div>
      <div>Arsitektur Hybrid PHP &amp; PBO</div>
    </footer>
  </div>
</div>

</div>
    </div>
  </div>
</div>

<style>
  .star-red {
    color: #dc2626;
    font-weight: bold;
  }
</style>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("label").forEach(function (label) {
      if (label.innerHTML.includes("*")) {
        label.innerHTML = label.innerHTML.replace(/\*/g, '<span class="star-red">*</span>');
      }
    });
  });
</script>

<?php require_once 'layout/footer.php'; ?>

<script src="js/script.js" defer></script>
</body>
</html>
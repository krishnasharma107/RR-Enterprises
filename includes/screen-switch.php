<script>
(function () {
  var want = window.innerWidth < 768 ? 'mobile' : 'desktop';
  var cur = '<?php echo rr_is_mobile() ? 'mobile' : 'desktop'; ?>';
  if (want !== cur) {
    document.cookie = 'rr_view=' + want + '; path=/; max-age=31536000; SameSite=Lax';
    location.reload();
  }
})();
</script>
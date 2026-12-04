</main>
<footer class="footer">AMU-ECSF Academics Department · Learning Material Collection System</footer>
<script src="<?= BASE_URL ?>/assets/app.js"></script>
<script>
if ('serviceWorker' in navigator && location.protocol === 'https:') {
  window.addEventListener('load', () => navigator.serviceWorker.register('<?= BASE_URL ?>/sw.js'));
}
</script>
</body>
</html>

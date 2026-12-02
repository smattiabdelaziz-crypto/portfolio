</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <a class="footer-signature" href="/index.php">Abdelaziz Smatti<span>Apprendre. Construire. Partager.</span></a>
        <p>© <?= e(date('Y')) ?> · Réalisé avec HTML, CSS, PHP & Python.</p>
        <a href="<?= e(url_sure($config['linkedin'] ?? '')) ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
    </div>
</footer>
</body>
</html>

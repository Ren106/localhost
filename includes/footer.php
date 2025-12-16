    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>关于我们</h4>
                    <p>菜禽直达致力于为您提供最新鲜、最健康的农产品，让健康生活从餐桌开始。</p>
                </div>
                <div class="footer-section">
                    <h4>快速链接</h4>
                    <ul>
                        <li><a href="<?php echo getBasePath(); ?>pages/products.php">产品中心</a></li>
                        <li><a href="<?php echo getBasePath(); ?>pages/cart.php">购物车</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>联系方式</h4>
                    <p>电话：400-888-6666</p>
                    <p>邮箱：info@ynau.com</p>
                    <p>地址：云南省昆明市云南农业大学</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo getBasePath(); ?>js/main.js"></script>
    <?php if(isset($extraJS)): ?>
        <?php foreach($extraJS as $js): ?>
            <script src="<?php echo getBasePath() . $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

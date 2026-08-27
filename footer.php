<?php
/**
 * College Leave Application Management System
 * Global Footer Component
 */
?>
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h5>🎓 <?= htmlspecialchars(COLLEGE_NAME) ?></h5>
                    <p style="font-size: 0.875rem; color: #94a3b8; line-height: 1.6; margin-bottom: 12px;">
                        An official institutional student management module enabling digitized leave workflows, verified approvals, and transparent status tracking.
                    </p>
                    <p style="font-size: 0.8125rem; color: #94a3b8; margin-bottom: 6px;">
                        📍 <strong>Address:</strong> <?= htmlspecialchars(COLLEGE_ADDRESS) ?>
                    </p>
                    <p style="font-size: 0.8125rem; color: #94a3b8; margin-bottom: 6px;">
                        📞 <strong>Phone:</strong> <?= htmlspecialchars(COLLEGE_PHONE) ?>
                    </p>
                    <p style="font-size: 0.8125rem; color: #94a3b8;">
                        ✉️ <strong>Email:</strong> <a href="mailto:<?= htmlspecialchars(COLLEGE_EMAIL) ?>" style="color: #93c5fd;"><?= htmlspecialchars(COLLEGE_EMAIL) ?></a>
                    </p>
                </div>
                <div class="footer-col">
                    <h5>📌 Quick Navigation</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">📝 Apply Student Leave</a></li>
                        <li><a href="track_application.php">🔍 Track Status by Name / Reg No</a></li>
                        <li><a href="admin/login.php">🔒 Counselor &amp; HOD Login</a></li>
                        <li><a href="admin/register.php">➕ Register New Counselor / HOD</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>💡 University &amp; Portal Info</h5>
                    <ul class="footer-links">
                        <li><span>🌐 Portal Domain: <strong><?= htmlspecialchars(PORTAL_DOMAIN) ?></strong></span></li>
                        <li><span>🏛️ Accreditation: <strong><?= htmlspecialchars(COLLEGE_CODE) ?></strong></span></li>
                        <li><span>Academic Year: 2026 - 2027</span></li>
                        <li><span>Portal Status: <strong style="color:#4ade80;">● Online</strong></span></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div>
                    &copy; <?= date('Y') ?> <?= htmlspecialchars(COLLEGE_NAME) ?> &bull; <?= htmlspecialchars(PORTAL_DOMAIN) ?>
                </div>
                <div>
                    All rights reserved &bull; Vignan Student Leave Management System
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript Bundle -->
    <script src="js/script.js"></script>
</body>
</html>

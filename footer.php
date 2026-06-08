    </main>

    <footer class="footer-edubengal">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-mortarboard-fill me-2"></i>EduBengal
                    </h5>
                    <p class="small opacity-75">
                        AI-Powered Automated Educational Platform for Bangladeshi NCTB Curriculum (Class 6–10).
                        Built for National Science Fair Competition.
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= htmlspecialchars($basePath) ?>/index.php"><i class="bi bi-chevron-right me-1"></i> Home</a></li>
                        <li class="mb-2"><a href="https://nctb.gov.bd" target="_blank" rel="noopener"><i class="bi bi-chevron-right me-1"></i> NCTB Official Portal</a></li>
                        <li class="mb-2"><a href="https://10minuteschool.com" target="_blank" rel="noopener"><i class="bi bi-chevron-right me-1"></i> 10 Minute School</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Innovation Features</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-light text-dark"><i class="bi bi-youtube me-1"></i> YouTube AI Engine</span>
                        <span class="badge bg-light text-dark"><i class="bi bi-robot me-1"></i> Gemini AI Teacher</span>
                        <span class="badge bg-light text-dark"><i class="bi bi-patch-check me-1"></i> Auto MCQ Quiz</span>
                        <span class="badge bg-light text-dark"><i class="bi bi-book me-1"></i> NCTB Library</span>
                    </div>
                </div>
            </div>
            <hr class="border-light opacity-25 my-4">
            <p class="text-center small mb-0 opacity-75">
                &copy; <?= date('Y') ?> EduBengal Science Fair Project | NCTB Curriculum Class 6–10
            </p>
        </div>
    </footer>

    <!-- Gemini AI Chatbot Widget -->
    <button class="chatbot-toggle" id="chatbotToggle" aria-label="Open AI Teacher">
        <i class="bi bi-robot"></i>
    </button>

    <div class="chatbot-panel" id="chatbotPanel">
        <div class="chatbot-header">
            <div>
                <h6><i class="bi bi-stars me-2"></i>AI শিক্ষক (Gemini)</h6>
                <small class="opacity-75">৬ষ্ঠ–১০ম শ্রেণীর জন্য বন্ধুসুলভ সহায়ক</small>
            </div>
            <button class="btn btn-sm btn-light rounded-circle" id="chatbotClose" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="chatbot-messages" id="chatbotMessages">
            <div class="chat-msg bot">
                <strong>স্বাগতম!</strong> আমি EduBengal AI শিক্ষক। গণিত, বিজ্ঞান, ইংরেজি বা যেকোনো বিষয়ে প্রশ্ন করুন। 😊
            </div>
        </div>
        <div class="chatbot-input-area">
            <input type="text" id="chatbotInput" placeholder="আপনার প্রশ্ন লিখুন..." maxlength="500" autocomplete="off">
            <button class="chatbot-send-btn" id="chatbotSend" aria-label="Send">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.EDUBENGAL_BASE = <?= json_encode($basePath, JSON_UNESCAPED_SLASHES) ?>;
    </script>
    <script src="<?= htmlspecialchars($basePath) ?>/assets/js/chatbot.js"></script>
    <?php if (!empty($extraScripts)): ?>
        <?php foreach ($extraScripts as $script): ?>
            <script src="<?= htmlspecialchars($basePath . '/' . ltrim($script, '/')) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

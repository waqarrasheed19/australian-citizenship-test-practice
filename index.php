<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/includes/QuestionBank.php';

$bank = new QuestionBank(get_pdo());
$questionCount = $bank->activeQuestionCount();

$page_title = 'Australian Citizenship Test Practice — Free Practice Questions & Mock Tests';
$page_description = 'Practise for the Australian Citizenship Test with realistic questions, timed mock tests and instant feedback. Updated question bank. Start free.';
$canonical_path = '/';
require_once __DIR__ . '/includes/header.php';
?>

<section style="background:var(--bg-subtle); padding:4rem 0 4.5rem; border-bottom:1px solid var(--border);">
    <div class="container" style="max-width:760px; text-align:center;">
        <span class="badge badge-blue" style="margin-bottom:1.25rem;">Updated for 2026 &middot; <?= (int)$questionCount ?>+ Practice Questions</span>
        <h1>Pass Your Citizenship Test With Confidence</h1>
        <p style="font-size:1.15rem; max-width:560px; margin:0 auto 2rem;">
            Practise with realistic Australian Citizenship Test questions, take timed mock tests and see exactly where you stand before test day.
        </p>
        <div style="display:flex; gap:0.9rem; justify-content:center; flex-wrap:wrap;">
            <a href="/practice" class="btn btn-primary btn-lg">Start Practising Free</a>
            <a href="/mock-test" class="btn btn-secondary btn-lg">Take a Mock Test</a>
        </div>

        <div style="display:flex; gap:2rem; justify-content:center; flex-wrap:wrap; margin-top:3rem; font-size:0.88rem; color:var(--ink-soft);">
            <span>✓ 2026 Updated Questions</span>
            <span>✓ Realistic Test Format</span>
            <span>✓ Instant Results</span>
            <span>✓ Free to Start</span>
        </div>
    </div>
</section>

<section class="container" style="padding:4.5rem 0;">
    <h2 class="text-center" style="margin-bottom:0.5rem;">How It Works</h2>
    <p class="text-center" style="max-width:520px; margin:0 auto 3rem;">A simple loop: practise, learn from what you get wrong, and test yourself under real conditions.</p>

    <div class="how-it-works-grid">
        <div>
            <div style="width:44px;height:44px;border-radius:10px;background:var(--blue-pale);color:var(--blue);display:flex;align-items:center;justify-content:center;font-weight:700;font-family:var(--font-display);margin-bottom:1rem;">1</div>
            <h3>Practise</h3>
            <p>Answer realistic citizenship test questions, one topic or all mixed together.</p>
        </div>
        <div>
            <div style="width:44px;height:44px;border-radius:10px;background:var(--blue-pale);color:var(--blue);display:flex;align-items:center;justify-content:center;font-weight:700;font-family:var(--font-display);margin-bottom:1rem;">2</div>
            <h3>Learn</h3>
            <p>See the correct answer and a plain-language explanation, right after each question.</p>
        </div>
        <div>
            <div style="width:44px;height:44px;border-radius:10px;background:var(--blue-pale);color:var(--blue);display:flex;align-items:center;justify-content:center;font-weight:700;font-family:var(--font-display);margin-bottom:1rem;">3</div>
            <h3>Test Yourself</h3>
            <p>Take a full 20-question mock test with the same timing and pass rule as the real thing.</p>
        </div>
        <div>
            <div style="width:44px;height:44px;border-radius:10px;background:var(--blue-pale);color:var(--blue);display:flex;align-items:center;justify-content:center;font-weight:700;font-family:var(--font-display);margin-bottom:1rem;">4</div>
            <h3>Track Progress</h3>
            <p>See your results and find out exactly which topics need more work.</p>
        </div>
    </div>
</section>

<section style="background:var(--bg-subtle); padding:4.5rem 0;">
    <div class="container">
        <h2 class="text-center" style="margin-bottom:3rem;">Why Practise With Us</h2>
        <div class="feature-cards-grid">
            <div class="card"><h3>Updated Question Bank</h3><p>Questions based on the current official study material, organised by topic.</p></div>
            <div class="card"><h3>Realistic Mock Tests</h3><p>20 questions, a 45-minute timer, and the same pass rule used on test day.</p></div>
            <div class="card"><h3>Instant Feedback</h3><p>Know immediately whether you got it right, with a clear explanation either way.</p></div>
            <div class="card"><h3>Mistake Tracking</h3><p>Questions you get wrong are saved so you can go back and practise them again.</p></div>
            <div class="card"><h3>Progress Tracking</h3><p>Watch your accuracy improve by topic as you keep practising.</p></div>
            <div class="card"><h3>Mobile Friendly</h3><p>Practise anywhere — the test interface works cleanly on any screen size.</p></div>
        </div>
    </div>
</section>

<section class="container" style="padding:4.5rem 0;">
    <div class="two-col-grid" style="align-items:center;">
        <div>
            <h2>Practise Under Real Test Conditions</h2>
            <p>The official test has 20 questions, a 45-minute time limit, and one rule that catches people out: you must answer <strong>all five</strong> Australian Values questions correctly, no matter how well you do elsewhere.</p>
            <p>Our mock test mirrors that exactly, so there are no surprises on the day.</p>
            <a href="/mock-test" class="btn btn-primary">Take a Mock Test</a>
        </div>
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                <span style="font-weight:600; color:var(--ink-soft); font-size:0.9rem;">Sample Result</span>
                <span class="badge badge-green">Strong Result</span>
            </div>
            <div class="pass-bar is-pass" style="margin:1.5rem 0 0.5rem;">
                <div class="pass-bar-fill" style="--fill:90%;"></div>
                <div class="pass-threshold"></div>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:0.85rem; color:var(--ink-soft); margin-bottom:1.25rem;">
                <span>18 / 20 correct</span>
                <span>90%</span>
            </div>
            <div class="values-gate">
                <div class="gate-dots">
                    <span class="gate-dot correct"></span><span class="gate-dot correct"></span><span class="gate-dot correct"></span><span class="gate-dot correct"></span><span class="gate-dot correct"></span>
                </div>
                <span class="gate-label"><strong>5/5</strong> Australian Values — required to pass</span>
            </div>
        </div>
    </div>
</section>

<section style="background:var(--bg-subtle); padding:4.5rem 0;">
    <div class="container" style="max-width:760px;">
        <h2 class="text-center" style="margin-bottom:2.5rem;">Start Free, Upgrade When You're Ready</h2>
        <div class="pricing-preview-grid">
            <div class="card">
                <h3>Free</h3>
                <p style="font-size:2rem; font-family:var(--font-display); font-weight:700; color:var(--ink); margin-bottom:0.25rem;">$0</p>
                <p>Enough practice and mock testing to see how the platform works and where you stand.</p>
                <a href="/practice" class="btn btn-secondary btn-block">Start Free</a>
            </div>
            <div class="card" style="border-color:var(--blue); box-shadow:var(--shadow-md);">
                <span class="badge badge-blue" style="margin-bottom:0.75rem;">One-time payment</span>
                <h3>Full Access</h3>
                <p style="font-size:2rem; font-family:var(--font-display); font-weight:700; color:var(--ink); margin-bottom:0.25rem;">$9.99</p>
                <p>Unlimited practice, unlimited mock tests, full mistake bank and your readiness score.</p>
                <a href="/pricing" class="btn btn-primary btn-block">Get Full Access</a>
            </div>
        </div>
    </div>
</section>

<section class="container" style="padding:4.5rem 0; max-width:760px;">
    <h2 class="text-center" style="margin-bottom:2rem;">Common Questions</h2>
    <div style="display:flex; flex-direction:column; gap:1rem;">
        <details class="card" style="cursor:pointer;">
            <summary style="font-weight:600; cursor:pointer;">Is this an official Australian Government website?</summary>
            <p style="margin-top:0.75rem;">No. Citizenshiptestpractice.com.au is an independent practice resource. It is not operated by, affiliated with, or endorsed by the Australian Government.</p>
        </details>
        <details class="card" style="cursor:pointer;">
            <summary style="font-weight:600; cursor:pointer;">Can I practise for free?</summary>
            <p style="margin-top:0.75rem;">Yes. You can start practising and take a mock test without paying anything. A one-time $9.99 upgrade unlocks the full question bank and unlimited testing.</p>
        </details>
        <details class="card" style="cursor:pointer;">
            <summary style="font-weight:600; cursor:pointer;">How many questions are on the real test?</summary>
            <p style="margin-top:0.75rem;">The official test has 20 questions. You need at least 75% correct overall, and you must answer all 5 Australian Values questions correctly.</p>
        </details>
    </div>
    <p class="text-center" style="margin-top:1.5rem;"><a href="/faq">View the full FAQ →</a></p>
</section>

<section style="background:var(--ink); padding:4rem 0; text-align:center;">
    <div class="container">
        <h2 style="color:#fff;">Ready to Start Practising?</h2>
        <p style="color:#C7CEE6; max-width:460px; margin:0 auto 2rem;">Start free and see exactly how prepared you are for test day.</p>
        <a href="/practice" class="btn btn-primary btn-lg">Start Practising Free</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

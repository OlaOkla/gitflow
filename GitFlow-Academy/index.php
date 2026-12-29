<?php
require_once __DIR__ . '/config/security.php';
$pageTitle = 'الرئيسية';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">من أول أمر إلى سير عمل احترافي</span>
    <h1>افهم Git، وخلّي إدارة مشاريعك <em>أذكى.</em></h1>
    <p>منصة تعليمية تفاعلية تأخذك خطوة بخطوة لفهم التحكم بالإصدارات، وإدارة الفروع، والعمل الجماعي، مع أمثلة ومختبر محاكاة آمن.</p>
    <div class="hero-actions"><a class="btn btn-primary" href="lessons.php">ابدئي رحلة التعلّم <span>←</span></a><a class="btn btn-ghost" href="lab.php">جرّبي المختبر</a></div>
    <div class="hero-proof"><span>✓ شرح عربي واضح</span><span>✓ تطبيق عملي</span><span>✓ من دون حساب</span></div>
  </div>
  <div class="hero-visual" aria-label="رسم توضيحي لسير عمل Git">
    <div class="terminal-top"><i></i><i></i><i></i><span>git-workflow</span></div>
    <div class="terminal-body"><p class="muted">$ git status</p><p class="green">On branch main</p><p class="muted">$ git add .</p><p class="muted">$ git commit -m "Build something great"</p><p class="cyan">[main a82f31] Build something great</p><div class="branch-line"><b>main</b><span></span><b>feature</b></div></div>
    <div class="floating-note">نسخة جديدة <strong>✓</strong></div>
  </div>
</section>
<section class="section-block">
  <div class="section-heading"><div><span class="eyebrow">رحلتك التعليمية</span><h2>تعلّم على مراحل واضحة</h2></div><a class="text-link" href="lessons.php">استكشاف كل الدروس ←</a></div>
  <div class="level-grid">
    <a class="level-card" href="lessons.php#level1"><span class="level-number">01</span><h3>الأساسيات</h3><p>افهم المستودعات، وحالات الملفات، وأوامر Git الأولى.</p><span class="card-arrow">↗</span></a>
    <a class="level-card" href="lessons.php#level2"><span class="level-number">02</span><h3>إدارة التغييرات</h3><p>قارن التغييرات، وتعلّم الفروع والدمج والتراجع.</p><span class="card-arrow">↗</span></a>
    <a class="level-card" href="lessons.php#level3"><span class="level-number">03</span><h3>المستودعات البعيدة</h3><p>اربط مشروعك وشارك التغييرات مع GitHub.</p><span class="card-arrow">↗</span></a>
    <a class="level-card" href="lessons.php#level4"><span class="level-number">04</span><h3>التعاون عبر GitHub</h3><p>تعرّف إلى Pull Requests وIssues ومراجعة الشيفرة.</p><span class="card-arrow">↗</span></a>
    <a class="level-card" href="lessons.php#level5"><span class="level-number">05</span><h3>موضوعات متقدمة</h3><p>تعمّق في rebase وcherry-pick والوسوم وسير العمل.</p><span class="card-arrow">↗</span></a>
  </div>
</section>
<section class="feature-band"><div><span class="eyebrow">تعلّم بالتجربة</span><h2>المعلومة تثبت عندما تطبّقها.</h2><p>استخدمي المختبر لمحاكاة الأوامر ومشاهدة تغيّر حالة المستودع من دون تنفيذ أي أمر حقيقي على جهازك.</p></div><a class="btn btn-light" href="lab.php">افتحي المختبر ←</a></section>
<?php include __DIR__ . '/includes/footer.php'; ?>

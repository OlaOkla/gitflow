<?php
require_once __DIR__ . '/config/security.php';
$pageTitle = 'المختبر العملي';
include __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><span class="eyebrow">جرّبي بنفسك</span><h1>Git Lab — المختبر العملي</h1><p>اكتبي أمرًا من الأوامر المدعومة وشاهدي نتيجة محاكاته. هذا المختبر تعليمي ولا ينفّذ أوامر حقيقية على جهازك.</p></section>
<section class="lab-layout">
  <div class="lab-console"><div class="console-head"><span><i></i><i></i><i></i> محاكي الطرفية</span><button id="resetLab" class="subtle-btn">إعادة ضبط</button></div><div class="console-output" id="labOutput" aria-live="polite"><p class="console-muted">GitFlow Academy — بيئة محاكاة تعليمية</p><p>اكتبي help لعرض الأوامر المدعومة.</p></div><form id="labForm" class="console-input"><label for="labCommand">$</label><input id="labCommand" autocomplete="off" placeholder="اكتبي أمر Git هنا..." aria-label="أمر Git"><button class="btn btn-primary" type="submit">تنفيذ</button></form></div>
  <aside class="lab-side"><h2>الأوامر المتاحة</h2><p>اختاري أمرًا لإضافته إلى سطر الأوامر.</p><div class="quick-commands"><?php foreach(['help','git init','git status','git add .','git commit -m "first commit"','git log','git branch','git switch -c feature','git merge feature','git remote -v','git push origin main','git pull origin main'] as $cmd): ?><button type="button" class="quick-command" data-command="<?= e($cmd) ?>"><?= e($cmd) ?></button><?php endforeach; ?></div><div class="repo-state"><h3>حالة المستودع</h3><p>الفرع الحالي: <b id="currentBranch">main</b></p><p>المستودع: <b id="repoStatus">غير مهيأ</b></p><p>عدد الالتزامات: <b id="commitCount">0</b></p></div></aside>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/config/security.php';
$pageTitle = 'دليل تعلّم Git';
include __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><span class="eyebrow">المعرفة من البداية</span><h1>دليل تعلّم Git</h1><p>هنا ستتعرفين إلى المفاهيم الأساسية، وأهم الأوامر، وكيفية استخدامها ضمن دورة عمل برمجية منظمة.</p></section>
<section class="content-section">
  <h2>ما هو Git؟</h2>
  <div class="content-panel"><p><strong>Git</strong> هو نظام للتحكم بإصدارات الملفات (Version Control System)، يساعد المبرمجين على تسجيل التغييرات التي تطرأ على ملفات المشروع، والعودة إلى إصدارات سابقة عند الحاجة.</p><p>يُستخدم في المشاريع الفردية والجماعية لتنظيم العمل البرمجي، ومعرفة من غيّر ماذا ومتى، وتسهيل التعاون بين أعضاء الفريق.</p></div>
  <h2>أهمية استخدام Git</h2>
  <div class="benefit-grid"><article><b>01</b><h3>متابعة التغييرات</h3><p>تسجيل التعديلات التي تحدث على ملفات المشروع.</p></article><article><b>02</b><h3>العمل الجماعي</h3><p>السماح لأكثر من مبرمج بالعمل على المشروع.</p></article><article><b>03</b><h3>استعادة الإصدارات</h3><p>إمكانية الرجوع إلى نسخة سابقة عند الحاجة.</p></article></div>
  <h2>أهم أوامر Git</h2>
  <div class="command-list">
    <?php
    $commands = [
      ['git init','إنشاء مستودع جديد','داخل مجلد المشروع، ينشئ مستودع Git محليًا.'],
      ['git status','معرفة حالة الملفات','يعرض الملفات الجديدة والمعدّلة والجاهزة للتسجيل.'],
      ['git add .','إضافة الملفات إلى مرحلة التجهيز','ينقل جميع التغييرات الحالية إلى Staging Area.'],
      ['git commit -m "message"','تسجيل التغييرات','ينشئ نقطة حفظ جديدة مع رسالة توضّح التغيير.'],
      ['git log','عرض سجل التعديلات','يعرض سجل عمليات Commit السابقة.'],
      ['git branch','عرض الفروع','يعرض الفروع المحلية الموجودة في المستودع.'],
      ['git switch -c feature','إنشاء فرع والانتقال إليه','ينشئ فرعًا جديدًا باسم feature وينتقل إليه.'],
      ['git merge feature','دمج فرع','يدمج تغييرات الفرع feature في الفرع الحالي.'],
      ['git remote -v','عرض المستودعات البعيدة','يعرض عناوين المستودعات البعيدة المرتبطة بالمشروع.'],
      ['git push origin main','رفع التغييرات','يرفع الالتزامات المحلية إلى الفرع main في المستودع البعيد.'],
      ['git pull origin main','جلب التغييرات ودمجها','يجلب التحديثات من المستودع البعيد ويدمجها في الفرع الحالي.'],
      ['git clone URL','استنساخ مستودع','ينشئ نسخة محلية من مستودع بعيد.']
    ];
    foreach ($commands as $i=>$c): ?>
    <article class="command-row"><span class="command-index"><?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span><div><h3><?= e($c[1]) ?></h3><code dir="ltr"><?= e($c[0]) ?></code><p><?= e($c[2]) ?></p></div><button class="copy-btn" type="button" data-copy="<?= e($c[0]) ?>">نسخ الأمر</button></article>
    <?php endforeach; ?>
  </div>
  <h2>الفرق بين Git و GitHub</h2>
  <div class="compare-grid"><article><h3>Git</h3><p>نظام للتحكم بإصدارات الملفات وإدارة التغييرات على جهاز المطوّر.</p></article><article><h3>GitHub</h3><p>منصة عبر الإنترنت لاستضافة مستودعات Git ومشاركة المشاريع والتعاون بين المبرمجين.</p></article></div>
  <h2>ما هو المستودع البعيد؟</h2>
  <div class="content-panel"><p>المستودع البعيد (Remote Repository) هو نسخة من مستودع المشروع مخزّنة على خادم خارجي مثل GitHub. يتيح مشاركة الملفات والتعديلات والعمل الجماعي.</p><ol class="steps"><li><code>git remote add origin URL</code><span>ربط المستودع المحلي بمستودع بعيد وتسميته origin.</span></li><li><code>git remote -v</code><span>عرض عناوين المستودعات البعيدة.</span></li><li><code>git clone URL</code><span>استنساخ مستودع بعيد إلى جهازك.</span></li><li><code>git push origin main</code><span>رفع التغييرات إلى الفرع main.</span></li><li><code>git pull origin main</code><span>جلب التغييرات ودمجها مع الفرع المحلي.</span></li><li><code>git fetch origin</code><span>جلب معلومات وتحديثات المستودع البعيد دون دمجها تلقائيًا.</span></li></ol></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>

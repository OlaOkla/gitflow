<?php
require_once __DIR__ . '/config/security.php';
$pageTitle = 'المسارات والدروس';
include __DIR__ . '/includes/header.php';
$levels = [
 ['id'=>'level1','n'=>'01','title'=>'المستوى الأول: الأساسيات','desc'=>'بناء فهم صحيح لـ Git ودورة العمل اليومية.','lessons'=>['ما هو Version Control؟','ما هو Git وRepository؟','تثبيت Git والتحقق من الإصدار','إعداد الهوية باستخدام git config','إنشاء مستودع باستخدام git init','Working Directory وStaging Area وRepository','الأوامر الأساسية: status وadd وcommit','كتابة رسائل Commit وعرض git log']],
 ['id'=>'level2','n'=>'02','title'=>'المستوى الثاني: إدارة التغييرات والفروع','desc'=>'إدارة نسخ المشروع والعمل على ميزات مستقلة.','lessons'=>['مقارنة التغييرات باستخدام git diff','التراجع والاستعادة: restore وreset وrevert','مفهوم الفروع باستخدام git branch','إنشاء الفروع والتنقل بينها وحذفها','دمج الفروع باستخدام git merge','حل Merge Conflicts خطوة بخطوة','الحفظ المؤقت باستخدام git stash']],
 ['id'=>'level3','n'=>'03','title'=>'المستوى الثالث: المستودعات البعيدة','desc'=>'ربط المشروع المحلي ومزامنته مع الخوادم.','lessons'=>['مفهوم Remote Repository','ربط المستودع باستخدام git remote','استنساخ المشاريع باستخدام git clone','رفع التغييرات باستخدام git push','جلب التغييرات: fetch وpull','تتبع الفروع البعيدة وحل مشكلات الرفض']],
 ['id'=>'level4','n'=>'04','title'=>'المستوى الرابع: GitHub والتعاون','desc'=>'التعاون ومراجعة الشيفرة وتنظيم العمل الجماعي.','lessons'=>['الفرق بين Git وGitHub','إنشاء مستودع على GitHub وربطه محليًا','Pull Requests ودورة المراجعة','Issues وتنظيم المهام','Fork وClone ومتى نستخدم كلًا منهما','مراجعة الشيفرة والتعاون ضمن فريق','README وgitignore والتراخيص']],
 ['id'=>'level5','n'=>'05','title'=>'المستوى الخامس: موضوعات متقدمة','desc'=>'أدوات احترافية لإدارة التاريخ وسير العمل.','lessons'=>['إعادة كتابة التاريخ باستخدام git rebase','انتقاء Commit باستخدام git cherry-pick','وسوم الإصدارات باستخدام git tag','البحث في التاريخ: blame وshow وlog','تنظيف المستودع وإدارة الملفات','استراتيجيات الفروع وسير العمل الجماعي','أفضل الممارسات والأخطاء الشائعة']]
];
?>
<section class="page-intro"><span class="eyebrow">خريطة الطريق</span><h1>المسارات التعليمية</h1><p>خمسة مستويات متدرجة، من المفاهيم الأولى حتى الممارسات المتقدمة في المشاريع الحقيقية.</p></section>
<div class="learning-layout"><aside class="level-nav"><strong>المستويات</strong><?php foreach($levels as $l): ?><a href="#<?= e($l['id']) ?>"><?= e($l['n']) ?> — <?= e(str_replace('المستوى '.$l['n'].': ','',$l['title'])) ?></a><?php endforeach; ?></aside><section class="levels-list">
<?php foreach($levels as $l): ?><article class="level-section" id="<?= e($l['id']) ?>"><div class="level-head"><span><?= e($l['n']) ?></span><div><h2><?= e($l['title']) ?></h2><p><?= e($l['desc']) ?></p></div></div><div class="lesson-items"><?php foreach($l['lessons'] as $i=>$lesson): $key=$l['id'].'-'.$i; ?><label class="lesson-item"><input type="checkbox" class="lesson-check" data-lesson="<?= e($key) ?>"><span class="lesson-dot"></span><span><?= e($lesson) ?></span><small>درس <?= $i+1 ?></small></label><?php endforeach; ?></div></article><?php endforeach; ?>
</section></div>
<?php include __DIR__ . '/includes/footer.php'; ?>

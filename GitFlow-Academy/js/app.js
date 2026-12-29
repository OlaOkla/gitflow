(() => {
  "use strict";
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

  // القائمة على الشاشات الصغيرة
  const menuToggle = $("#menuToggle");
  const mainNav = $("#mainNav");
  if (menuToggle && mainNav) {
    menuToggle.addEventListener("click", () => {
      const opened = mainNav.classList.toggle("open");
      menuToggle.setAttribute("aria-expanded", String(opened));
    });
  }

  // الوضع الليلي مع حفظ التفضيل
  const themeToggle = $("#themeToggle");
  const savedTheme = localStorage.getItem("gfa-theme");
  if (savedTheme === "dark") document.body.classList.add("dark-mode");
  if (themeToggle) {
    themeToggle.addEventListener("click", () => {
      document.body.classList.toggle("dark-mode");
      localStorage.setItem("gfa-theme", document.body.classList.contains("dark-mode") ? "dark" : "light");
    });
  }

  // نسخ أوامر Git
  $$(".copy-btn").forEach(button => {
    button.addEventListener("click", async () => {
      const command = button.dataset.copy || "";
      try {
        await navigator.clipboard.writeText(command);
        button.textContent = "تم النسخ ✓";
        button.classList.add("copied");
      } catch {
        const area = document.createElement("textarea");
        area.value = command;
        document.body.appendChild(area);
        area.select();
        document.execCommand("copy");
        area.remove();
        button.textContent = "تم النسخ ✓";
      }
      setTimeout(() => { button.textContent = "نسخ الأمر"; button.classList.remove("copied"); }, 1600);
    });
  });

  // حفظ الدروس المكتملة محلياً
  const progressKey = "gfa-completed-lessons";
  let completed = [];
  try { completed = JSON.parse(localStorage.getItem(progressKey) || "[]"); } catch { completed = []; }
  $$(".lesson-check").forEach(check => {
    const key = check.dataset.lesson;
    check.checked = completed.includes(key);
    check.closest(".lesson-item")?.classList.toggle("done", check.checked);
    check.addEventListener("change", () => {
      completed = check.checked ? [...new Set([...completed, key])] : completed.filter(item => item !== key);
      localStorage.setItem(progressKey, JSON.stringify(completed));
      check.closest(".lesson-item")?.classList.toggle("done", check.checked);
    });
  });

  // محاكي Git تعليمي بقائمة سماح؛ لا ينفذ أوامر نظام
  const labForm = $("#labForm");
  const labCommand = $("#labCommand");
  const labOutput = $("#labOutput");
  if (labForm && labCommand && labOutput) {
    let state = { initialized:false, staged:false, commits:0, branch:"main", branches:["main"], remote:false, log:[] };
    const print = (message, type = "") => {
      const p = document.createElement("p");
      p.textContent = message;
      if (type) p.className = type;
      labOutput.appendChild(p);
      labOutput.scrollTop = labOutput.scrollHeight;
    };
    const updateState = () => {
      $("#currentBranch").textContent = state.branch;
      $("#repoStatus").textContent = state.initialized ? "مهيأ" : "غير مهيأ";
      $("#commitCount").textContent = String(state.commits);
    };
    const run = raw => {
      const command = raw.trim();
      if (!command) return;
      print("$ " + command);
      if (command === "help") {
        print("الأوامر: git init | git status | git add . | git commit -m \"message\" | git log | git branch | git switch -c NAME | git switch NAME | git merge NAME | git remote add origin URL | git remote -v | git push origin main | git pull origin main");
      } else if (command === "git init") {
        state.initialized = true; print("Initialized empty Git repository (simulation).", "console-success");
      } else if (command === "git status") {
        if (!state.initialized) print("لم يتم إنشاء مستودع بعد. ابدئي بالأمر git init.", "console-error");
        else print("On branch " + state.branch + ". " + (state.staged ? "Changes to be committed." : "Working tree clean (simulation)."), "console-success");
      } else if (command === "git add ." || command === "git add -A") {
        if (!state.initialized) print("أنشئي المستودع أولاً باستخدام git init.", "console-error");
        else { state.staged = true; print("تمت إضافة التغييرات إلى Staging Area (محاكاة).", "console-success"); }
      } else if (/^git commit -m\s+(['"]).+\1$/.test(command)) {
        if (!state.initialized) print("أنشئي المستودع أولاً.", "console-error");
        else if (!state.staged) print("لا توجد تغييرات مجهزة. نفّذي git add . أولاً.", "console-error");
        else { state.commits++; state.staged = false; state.log.unshift("commit " + state.commits + " — " + command); print("تم إنشاء Commit رقم " + state.commits + " (محاكاة).", "console-success"); }
      } else if (command === "git log") {
        if (!state.commits) print("لا توجد عمليات Commit حتى الآن.");
        else state.log.forEach(item => print(item));
      } else if (command === "git branch") {
        state.branches.forEach(branch => print((branch === state.branch ? "* " : "  ") + branch));
      } else if (/^git switch -c [A-Za-z0-9._/-]+$/.test(command)) {
        const name = command.split(/\s+/)[3];
        if (!state.initialized) print("أنشئي المستودع أولاً.", "console-error");
        else if (state.branches.includes(name)) print("هذا الفرع موجود مسبقاً.", "console-error");
        else { state.branches.push(name); state.branch = name; print("Switched to a new branch '" + name + "'.", "console-success"); }
      } else if (/^git switch [A-Za-z0-9._/-]+$/.test(command)) {
        const name = command.split(/\s+/)[2];
        if (!state.branches.includes(name)) print("الفرع غير موجود. أنشئيه أولاً باستخدام git switch -c " + name, "console-error");
        else { state.branch = name; print("Switched to branch '" + name + "'.", "console-success"); }
      } else if (/^git merge [A-Za-z0-9._/-]+$/.test(command)) {
        const name = command.split(/\s+/)[2];
        if (!state.branches.includes(name)) print("الفرع المطلوب غير موجود.", "console-error");
        else if (name === state.branch) print("أنتِ بالفعل على الفرع نفسه.", "console-error");
        else { state.commits++; state.log.unshift("merge " + name + " into " + state.branch); print("تمت محاكاة دمج الفرع " + name + ".", "console-success"); }
      } else if (/^git remote add origin https?:\/\/\S+$/.test(command)) {
        state.remote = true; print("تم ربط المستودع البعيد origin (محاكاة).", "console-success");
      } else if (command === "git remote -v") {
        print(state.remote ? "origin  https://example.com/user/project.git (fetch/push)" : "لا يوجد remote مرتبط بعد.");
      } else if (command === "git push origin main" || command === "git pull origin main") {
        print(state.remote ? "اكتملت محاكاة " + command + " بنجاح." : "اربطي مستودعاً بعيداً أولاً باستخدام git remote add origin URL.", state.remote ? "console-success" : "console-error");
      } else {
        print("هذا الأمر غير مدعوم في المختبر. اكتبي help لرؤية قائمة الأوامر.", "console-error");
      }
      updateState();
    };
    labForm.addEventListener("submit", event => { event.preventDefault(); run(labCommand.value); labCommand.value = ""; labCommand.focus(); });
    $$(".quick-command").forEach(button => button.addEventListener("click", () => { labCommand.value = button.dataset.command || ""; labCommand.focus(); }));
    $("#resetLab")?.addEventListener("click", () => {
      state = { initialized:false, staged:false, commits:0, branch:"main", branches:["main"], remote:false, log:[] };
      labOutput.replaceChildren();
      print("تمت إعادة ضبط بيئة المحاكاة.");
      updateState();
    });
    updateState();
  }
})();
<!-- BEGIN: Admin Users & Permissions Management Page -->
<div class="space-y-6">
  
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
    <div>
      <div class="flex items-center gap-2">
        <span class="w-8 h-8 rounded-xl bg-brand-blue text-white flex items-center justify-center font-bold text-sm shadow-sm">
          <span class="material-symbols-outlined text-lg">admin_panel_settings</span>
        </span>
        <h1 class="text-2xl font-black text-brand-navy">فريق العمل وصلاحيات النظام</h1>
      </div>
      <p class="text-xs text-slate-500 mt-1">التحكم في أدوار وصلاحيات المدراء، ومسؤولي التخليص الميداني، ومسؤولي المبيعات والمحتوى.</p>
    </div>

    <button onclick="openModal('addUserModal')" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-md transition-all flex items-center gap-2">
      <span class="material-symbols-outlined text-sm">person_add</span>
      <span>إضافة مستخدم جديد</span>
    </button>
  </div>

  <!-- Users Table -->
  <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-right text-xs">
        <thead>
          <tr class="bg-slate-50 text-slate-500 border-b border-slate-200 font-bold uppercase">
            <th class="p-4">الاسم الكامل</th>
            <th class="p-4">البريد الإلكتروني</th>
            <th class="p-4">رقم الجوال</th>
            <th class="p-4">الدور / الرول</th>
            <th class="p-4">الصلاحيات المفعلة</th>
            <th class="p-4">الحالة</th>
            <th class="p-4 text-center">الإجراءات</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-800">
          <?php foreach ($users as $usr): ?>
            <?php 
              $userPerms = !empty($usr['permissions']) ? json_decode($usr['permissions'], true) : [];
              if (!is_array($userPerms)) $userPerms = [];
            ?>
            <tr class="hover:bg-slate-50/80 transition-colors">
              <td class="p-4">
                <div class="font-bold text-slate-900"><?= htmlspecialchars($usr['name']) ?></div>
                <span class="text-[10px] text-slate-400">انضم: <?= date('d M Y', strtotime($usr['created_at'])) ?></span>
              </td>
              <td class="p-4 font-code-tracking text-slate-600" dir="ltr"><?= htmlspecialchars($usr['email']) ?></td>
              <td class="p-4 font-code-tracking text-slate-600" dir="ltr"><?= htmlspecialchars($usr['phone'] ?? '—') ?></td>
              <td class="p-4">
                <?php if ($usr['role'] === 'admin'): ?>
                  <span class="px-3 py-1 rounded-full bg-purple-50 text-purple-700 border border-purple-200 font-bold text-[11px] inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">shield_person</span>
                    <span>المدير العام</span>
                  </span>
                <?php elseif ($usr['role'] === 'operations'): ?>
                  <span class="px-3 py-1 rounded-full bg-blue-50 text-brand-blue border border-blue-200 font-bold text-[11px] inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">local_shipping</span>
                    <span>مسؤول عمليات وتخليص</span>
                  </span>
                <?php elseif ($usr['role'] === 'sales'): ?>
                  <span class="px-3 py-1 rounded-full bg-sky-50 text-sky-700 border border-sky-200 font-bold text-[11px] inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">request_quote</span>
                    <span>خدمة عملاء ومبيعات</span>
                  </span>
                <?php elseif ($usr['role'] === 'editor'): ?>
                  <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold text-[11px] inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">edit_note</span>
                    <span>محرر محتوى ومدونة</span>
                  </span>
                <?php else: ?>
                  <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 font-bold text-[11px] inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">badge</span>
                    <span>موظف عام</span>
                  </span>
                <?php endif; ?>
              </td>
              <td class="p-4">
                <?php if ($usr['role'] === 'admin'): ?>
                  <span class="text-xs font-semibold text-purple-700">كامل الصلاحيات (Super Admin)</span>
                <?php elseif (!empty($userPerms)): ?>
                  <div class="flex flex-wrap gap-1 max-w-xs">
                    <?php 
                      $pLabels = [
                        'manage_shipments' => 'الشحنات',
                        'manage_quotes'    => 'عروض الأسعار',
                        'manage_articles'  => 'المدونة',
                        'manage_settings'  => 'الإعدادات والصور',
                        'manage_users'     => 'المستخدمين',
                        'view_audit_logs'  => 'سجل الرقابة'
                      ];
                      foreach ($userPerms as $up):
                    ?>
                      <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold"><?= $pLabels[$up] ?? $up ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php else: ?>
                  <span class="text-slate-400 text-xs">صلاحيات الدور الافتراضية</span>
                <?php endif; ?>
              </td>
              <td class="p-4">
                <?php if ($usr['status'] === 'active'): ?>
                  <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 font-bold text-[10px] border border-emerald-200">نشط</span>
                <?php else: ?>
                  <span class="px-2.5 py-0.5 rounded-full bg-red-50 text-red-800 font-bold text-[10px] border border-red-200">معطل</span>
                <?php endif; ?>
              </td>
              <td class="p-4 text-center">
                <button type="button" onclick="openModal('editUserModal_<?= $usr['id'] ?>')" 
                        class="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-brand-blue font-bold text-xs transition-colors inline-flex items-center gap-1 border border-sky-200">
                  <span class="material-symbols-outlined text-sm">tune</span>
                  <span>تعديل الصلاحيات</span>
                </button>
              </td>
            </tr>

            <!-- Edit User & Permissions Modal -->
            <div id="editUserModal_<?= $usr['id'] ?>" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
              <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl space-y-5 border border-slate-200 text-right">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                  <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-xl bg-sky-50 text-brand-blue flex items-center justify-center font-bold">
                      <span class="material-symbols-outlined text-lg">manage_accounts</span>
                    </span>
                    <h3 class="text-base font-bold text-brand-navy">تعديل صلاحيات: <?= htmlspecialchars($usr['name']) ?></h3>
                  </div>
                  <button type="button" onclick="closeModal('editUserModal_<?= $usr['id'] ?>')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                </div>

                <form action="<?= \Madar\View::url("admin/users/{$usr['id']}/update") ?>" method="POST" class="space-y-4 text-xs">
                  <?= \Madar\Security::csrfField() ?>

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                      <label class="block font-bold text-slate-700 mb-1">الاسم الكامل *</label>
                      <input type="text" name="name" required value="<?= htmlspecialchars($usr['name']) ?>"
                             class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold">
                    </div>
                    <div>
                      <label class="block font-bold text-slate-700 mb-1">البريد الإلكتروني *</label>
                      <input type="email" name="email" required value="<?= htmlspecialchars($usr['email']) ?>" dir="ltr"
                             class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
                    </div>
                  </div>

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                      <label class="block font-bold text-slate-700 mb-1">رقم الجوال:</label>
                      <input type="text" name="phone" value="<?= htmlspecialchars($usr['phone'] ?? '') ?>" dir="ltr"
                             class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                      <label class="block font-bold text-slate-700 mb-1">حالة الحساب:</label>
                      <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold">
                        <option value="active" <?= $usr['status'] === 'active' ? 'selected' : '' ?>>نشط - مصرح له بالدخول</option>
                        <option value="inactive" <?= $usr['status'] === 'inactive' ? 'selected' : '' ?>>معطل - إيقاف الدخول مؤقتاً</option>
                      </select>
                    </div>
                  </div>

                  <div>
                    <label class="block font-bold text-slate-700 mb-1">الدور الوظيفي الرئيسي (Role):</label>
                    <select name="role" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold text-brand-navy">
                      <option value="admin" <?= $usr['role'] === 'admin' ? 'selected' : '' ?>>المدير العام (Super Admin - صلاحية شاملة لكافة الأقسام)</option>
                      <option value="operations" <?= $usr['role'] === 'operations' ? 'selected' : '' ?>>مسؤول عمليات وتخليص (إدارة الشحنات والبيانات والمستندات)</option>
                      <option value="sales" <?= $usr['role'] === 'sales' ? 'selected' : '' ?>>خدمة عملاء ومبيعات (متابعة طلبات الأسعار والتواصل)</option>
                      <option value="editor" <?= $usr['role'] === 'editor' ? 'selected' : '' ?>>محرر محتوى ومدونة (إدارة ونشر مقالات الدليل والمدونة)</option>
                      <option value="staff" <?= $usr['role'] === 'staff' ? 'selected' : '' ?>>موظف عام (صلاحيات مخصصة حسب القائمة أدناه)</option>
                    </select>
                  </div>

                  <!-- Specific Permissions Checklist -->
                  <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2.5">
                    <span class="block font-bold text-slate-800 text-xs">تخصيص الصلاحيات الدقيقة لهذا المستخدم:</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">
                      <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-slate-200 cursor-pointer hover:border-brand-blue">
                        <input type="checkbox" name="perm_manage_shipments" value="1" <?= (in_array('manage_shipments', $userPerms, true) || $usr['role'] === 'admin' || $usr['role'] === 'operations') ? 'checked' : '' ?> class="rounded text-brand-blue">
                        <span class="font-bold text-slate-700">إدارة الشحنات والوثائق الجمركية</span>
                      </label>
                      <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-slate-200 cursor-pointer hover:border-brand-blue">
                        <input type="checkbox" name="perm_manage_quotes" value="1" <?= (in_array('manage_quotes', $userPerms, true) || $usr['role'] === 'admin' || $usr['role'] === 'sales') ? 'checked' : '' ?> class="rounded text-brand-blue">
                        <span class="font-bold text-slate-700">إدارة عروض الأسعار والمراسلات</span>
                      </label>
                      <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-slate-200 cursor-pointer hover:border-brand-blue">
                        <input type="checkbox" name="perm_manage_articles" value="1" <?= (in_array('manage_articles', $userPerms, true) || $usr['role'] === 'admin' || $usr['role'] === 'editor') ? 'checked' : '' ?> class="rounded text-brand-blue">
                        <span class="font-bold text-slate-700">إدارة مقالات المدونة ودليل الموانئ</span>
                      </label>
                      <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-slate-200 cursor-pointer hover:border-brand-blue">
                        <input type="checkbox" name="perm_manage_settings" value="1" <?= (in_array('manage_settings', $userPerms, true) || $usr['role'] === 'admin') ? 'checked' : '' ?> class="rounded text-brand-blue">
                        <span class="font-bold text-slate-700">إعدادات الموقع، الشعار، وإدارة الصور</span>
                      </label>
                      <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-slate-200 cursor-pointer hover:border-brand-blue">
                        <input type="checkbox" name="perm_manage_users" value="1" <?= (in_array('manage_users', $userPerms, true) || $usr['role'] === 'admin') ? 'checked' : '' ?> class="rounded text-brand-blue">
                        <span class="font-bold text-slate-700">إدارة فريق العمل والصلاحيات</span>
                      </label>
                      <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-slate-200 cursor-pointer hover:border-brand-blue">
                        <input type="checkbox" name="perm_view_audit_logs" value="1" <?= (in_array('view_audit_logs', $userPerms, true) || $usr['role'] === 'admin') ? 'checked' : '' ?> class="rounded text-brand-blue">
                        <span class="font-bold text-slate-700">استعراض سجل الرقابة وتتبع العمليات</span>
                      </label>
                    </div>
                  </div>

                  <div>
                    <label class="block font-bold text-slate-700 mb-1">تعيين كلمة مرور جديدة (اتركه فارغاً للإبقاء على الحالية):</label>
                    <input type="password" name="new_password" placeholder="أدخل كلمة مرور جديدة فقط عند الرغبة في التغيير"
                           class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
                  </div>

                  <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1467B3] hover:bg-[#0A192F] text-white font-bold text-xs shadow-md transition-all">
                      حفظ وتحديث الصلاحيات
                    </button>
                    <button type="button" onclick="closeModal('editUserModal_<?= $usr['id'] ?>')" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold">
                      إلغاء
                    </button>
                  </div>
                </form>
              </div>
            </div>

          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Add User Modal -->
<div id="addUserModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl space-y-4 border border-slate-200 text-right">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-2">
        <span class="w-8 h-8 rounded-xl bg-sky-50 text-brand-blue flex items-center justify-center font-bold">
          <span class="material-symbols-outlined text-lg">person_add</span>
        </span>
        <h3 class="text-base font-bold text-brand-navy">إضافة موظف / مسؤول جديد</h3>
      </div>
      <button onclick="closeModal('addUserModal')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
    </div>

    <form action="<?= \Madar\View::url('admin/users/create') ?>" method="POST" class="space-y-4 text-xs">
      <?= \Madar\Security::csrfField() ?>

      <div>
        <label class="block font-bold text-slate-700 mb-1">الاسم الكامل *</label>
        <input type="text" name="name" required placeholder="مثال: م. عبد الله المطيري"
               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold">
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">البريد الإلكتروني المهني *</label>
        <input type="email" name="email" required placeholder="user@madar-alard.sa" dir="ltr"
               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">رقم الجوال:</label>
        <input type="text" name="phone" placeholder="0501234567" dir="ltr"
               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">الدور الوظيفي والصلاحية في النظام:</label>
        <select name="role" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold text-brand-navy">
          <option value="operations">مسؤول عمليات وتخليص ميداني (إدارة الشحنات والوثائق)</option>
          <option value="sales">خدمة عملاء ومبيعات (متابعة طلبات عروض الأسعار)</option>
          <option value="editor">محرر محتوى (نشر مقالات المدونة ودليل الموانئ)</option>
          <option value="admin">مدير عام (كافة الصلاحيات والإعدادات)</option>
          <option value="staff">موظف عام</option>
        </select>
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">كلمة المرور المؤقتة * (8 خانات كحد أدنى):</label>
        <input type="password" name="password" required placeholder="••••••••"
               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button" onclick="closeModal('addUserModal')" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100 font-bold">إلغاء</button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold">حفظ وإضافة المستخدم</button>
      </div>
    </form>
  </div>
</div>

<?php
  $isEn = (\Madar\View::lang() === 'en');
  $fData = $formData ?? [];
  $valName = htmlspecialchars($fData['fullName'] ?? $fData['client_name'] ?? $_POST['fullName'] ?? $_POST['client_name'] ?? '');
  $valCompany = htmlspecialchars($fData['companyName'] ?? $fData['company_name'] ?? $_POST['companyName'] ?? $_POST['company_name'] ?? '');
  $valPhone = htmlspecialchars($fData['phone'] ?? $_POST['phone'] ?? '');
  $valEmail = htmlspecialchars($fData['email'] ?? $_POST['email'] ?? '');
  $valDetails = htmlspecialchars($fData['shipmentDetails'] ?? $fData['shipment_details'] ?? $_POST['shipmentDetails'] ?? $_POST['shipment_details'] ?? '');
  $valService = $fData['serviceType'] ?? $fData['service_type'] ?? $selectedService ?? '';
  $valPort = $fData['customsPort'] ?? $fData['port_name'] ?? $prefillPort ?? '';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16" data-purpose="contact-and-quote-page">
  
  <!-- Page Title & Introductory Header -->
  <section class="text-center max-w-3xl mx-auto mb-12 sm:mb-16" data-purpose="intro-section">
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sky-50 border border-sky-200 text-sky-600 text-xs font-bold mb-4">
      <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] animate-pulse"></span>
      <span><?= $isEn ? 'Direct Instant Quotation' : 'خدمة تسعير فورية ومباشرة' ?></span>
    </div>
    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-brand-navy tracking-tight mb-4">
      <?= $isEn ? 'Contact Us & Request an Instant Quote' : 'تواصل معنا واطلب عرض سعر فوري' ?>
    </h1>
    <p class="text-base sm:text-lg text-slate-600 font-normal leading-relaxed">
      <?= $isEn ? 'Our team of certified customs brokers is ready to assess your shipment and provide a precise cost estimate with zero obligation.' : 'فريقنا من المخلصين الجمركيين المعتمدين جاهز لدراسة شحنتك وتقديم بيان تكاليف دقيق بدون أي التزام.' ?>
    </p>
  </section>

  <!-- Main Dual-Column Grid Layout -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
    
    <!-- Right Column: Quotation & Contact Form -->
    <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-10 border border-brand-border shadow-sm" data-purpose="quote-form-container" id="quote-form">
      
      <div class="mb-8 border-b border-gray-100 pb-5">
        <h2 class="text-2xl font-bold text-brand-navy"><?= $isEn ? 'Shipment & Inquiry Details' : 'بيانات الشحنة والطلب' ?></h2>
        <p class="text-sm text-slate-500 mt-1"><?= $isEn ? 'Please fill out the following fields accurately to help us calculate duties and clearance costs.' : 'يرجى تعبئة الحقول التالية بدقة لمساعدتنا في احتساب الرسوم والبيان الجمركي.' ?></p>
      </div>

      <!-- Success State Notice (when submitted) -->
      <?php if (!empty($quoteSubmitted)): ?>
        <div class="mb-8 rounded-2xl bg-emerald-50 border border-emerald-200 p-6 shadow-sm transition-all" data-purpose="submission-preview-card" role="alert">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex-shrink-0 flex items-center justify-center mt-0.5 shadow-md">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-base font-bold text-emerald-950 mb-1"><?= $isEn ? 'Your inquiry has been received successfully!' : 'تم استلام طلبك بنجاح!' ?></h3>
              <p class="text-sm text-emerald-900 leading-relaxed mb-2">
                <?= $isEn ? 'Inquiry Reference Number:' : 'الرقم المرجعي للطلب:' ?> <span class="font-bold font-code-tracking text-emerald-950 inline-block bg-white px-2.5 py-1 rounded border border-emerald-300" dir="ltr"><?= htmlspecialchars($quoteReference) ?></span>
              </p>
              <p class="text-xs text-emerald-800">
                <?= $isEn ? 'A certified customs consultant will contact you within 2 hours with the official quotation.' : 'سيتواصل معك مستشار جمركي معتمد لدراسة تفاصيل الشحنة وتزويدك بعرض السعر الرسمي خلال وقت وجيز.' ?>
              </p>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Dedicated Validation Flash Warning if Error -->
      <?php $pageFlashes = \Madar\View::getFlashes(); ?>
      <?php if (!empty($pageFlashes['error'])): ?>
        <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-5 text-red-900 shadow-sm" role="alert">
          <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-red-600 text-2xl mt-0.5">error</span>
            <div class="text-xs sm:text-sm font-bold space-y-1">
              <?php foreach ($pageFlashes['error'] as $err): ?>
                <div><?= $err ?></div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Real Form submission with PDF File Upload -->
      <form action="<?= \Madar\View::url('quote') ?>" method="POST" enctype="multipart/form-data" class="space-y-6" id="rfq-main-form">
        <?= \Madar\Security::csrfField() ?>

        <!-- Full Name & Company Name -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2" for="fullName"><?= $isEn ? 'Full Name' : 'الاسم الكامل' ?> <span class="text-sky-600">*</span></label>
            <input class="w-full rounded-xl border border-slate-300 focus:border-sky-500 focus:ring focus:ring-sky-200 transition-colors py-3 px-4 text-sm text-slate-800 placeholder-slate-400" id="fullName" name="fullName" placeholder="<?= $isEn ? 'e.g. Abdulaziz Alfahad' : 'مثال: عبد العزيز الفهد' ?>" required type="text" value="<?= $valName ?>"/>
            <input type="hidden" name="client_name" id="client_name_alias" value="<?= $valName ?>"/>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2" for="companyName"><?= $isEn ? 'Company / Business Name' : 'اسم المنشأة / الشركة' ?> <span class="text-xs text-slate-400 font-normal"><?= $isEn ? '(Optional)' : '(اختياري)' ?></span></label>
            <input class="w-full rounded-xl border border-slate-300 focus:border-sky-500 focus:ring focus:ring-sky-200 transition-colors py-3 px-4 text-sm text-slate-800 placeholder-slate-400" id="companyName" name="companyName" placeholder="<?= $isEn ? 'Supply & Logistics Co.' : 'شركة التوريد والخدمات' ?>" type="text" value="<?= $valCompany ?>"/>
            <input type="hidden" name="company_name" id="company_name_alias" value="<?= $valCompany ?>"/>
          </div>
        </div>

        <!-- Phone Number & Email -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2" for="phone"><?= $isEn ? 'Saudi Mobile Number' : 'رقم الجوال للتواصل' ?> <span class="text-sky-600">*</span></label>
            <div class="relative flex items-center">
              <div class="absolute left-0 inset-y-0 flex items-center justify-center pl-3.5 pr-2.5 bg-slate-50 border-r border-slate-200 rounded-l-xl text-slate-500 text-xs font-bold" dir="ltr">
                +966
              </div>
              <input class="w-full rounded-xl border border-slate-300 focus:border-sky-500 focus:ring focus:ring-sky-200 transition-colors py-3 pl-20 pr-4 text-sm text-slate-800 placeholder-slate-400 font-code-tracking text-left" dir="ltr" id="phone" name="phone" placeholder="05xxxxxxxx" required type="tel" value="<?= $valPhone ?>"/>
            </div>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2" for="email"><?= $isEn ? 'Email Address' : 'البريد الإلكتروني' ?> <span class="text-xs text-slate-400 font-normal"><?= $isEn ? '(Optional)' : '(اختياري)' ?></span></label>
            <input class="w-full rounded-xl border border-slate-300 focus:border-sky-500 focus:ring focus:ring-sky-200 transition-colors py-3 px-4 text-sm text-slate-800 placeholder-slate-400 text-left font-sans" dir="ltr" id="email" name="email" placeholder="client@example.com" type="email" value="<?= $valEmail ?>"/>
          </div>
        </div>

        <!-- Service Selection & Customs Port -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2" for="serviceType"><?= $isEn ? 'Requested Service Type' : 'نوع الخدمة المطلوبة' ?> <span class="text-sky-600">*</span></label>
            <select class="w-full rounded-xl border border-slate-300 focus:border-sky-500 focus:ring focus:ring-sky-200 transition-colors py-3 px-4 text-sm text-slate-800 bg-white" id="serviceType" name="serviceType" required>
              <option disabled <?= empty($valService) ? 'selected' : '' ?> value=""><?= $isEn ? 'Select Service' : 'اختر الخدمة' ?></option>
              <option value="import" <?= $valService === 'import' || $valService === 'sea_import' || $valService === 'sea-air-imports' ? 'selected' : '' ?>><?= $isEn ? 'Sea & Air Import Clearance' : 'تخليص واردات بحرية وجوية' ?></option>
              <option value="export" <?= $valService === 'export' || $valService === 'export-clearance' ? 'selected' : '' ?>><?= $isEn ? 'Export Clearance & Documentation' : 'تخليص وتجهيز الصادرات' ?></option>
              <option value="transit" <?= $valService === 'transit' || $valService === 'transit-clearance' ? 'selected' : '' ?>><?= $isEn ? 'Transit & Free Zones Services' : 'خدمات الترانزيت والمناطق الحرة' ?></option>
              <option value="saber" <?= $valService === 'saber' || $valService === 'saber-sfda' ? 'selected' : '' ?>><?= $isEn ? 'SABER & SFDA Conformity Certificates' : 'شهادات سابر وهيئة الغذاء والدواء' ?></option>
              <option value="consulting" <?= $valService === 'consulting' || $valService === 'tariff-consulting' ? 'selected' : '' ?>><?= $isEn ? 'Customs Tariff & HS Code Consulting' : 'الاستشارات وبنود التعريفة (HS Code)' ?></option>
              <option value="land-transport" <?= $valService === 'land-transport' ? 'selected' : '' ?>><?= $isEn ? 'Inland Transportation & Delivery' : 'النقل البري وتوصيل المستودعات' ?></option>
            </select>
            <input type="hidden" name="service_type" id="service_type_alias" value="<?= htmlspecialchars($valService) ?>"/>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2" for="customsPort"><?= $isEn ? 'Customs Port for Operation' : 'المنفذ الجمركي للعملية' ?> <span class="text-sky-600">*</span></label>
            <select class="w-full rounded-xl border border-slate-300 focus:border-sky-500 focus:ring focus:ring-sky-200 transition-colors py-3 px-4 text-sm text-slate-800 bg-white" id="customsPort" name="customsPort" required>
              <option disabled <?= empty($valPort) ? 'selected' : '' ?> value=""><?= $isEn ? 'Select Customs Port' : 'اختر المنفذ' ?></option>
              <option value="dammam-port" <?= $valPort === 'dammam-port' || $valPort === 'dammam' ? 'selected' : '' ?>><?= $isEn ? 'King Abdulaziz Port - Dammam' : 'ميناء الملك عبد العزيز - الدمام' ?></option>
              <option value="jeddah-port" <?= $valPort === 'jeddah-port' || $valPort === 'jeddah' ? 'selected' : '' ?>><?= $isEn ? 'Jeddah Islamic Port' : 'ميناء جدة الإسلامي' ?></option>
              <option value="riyadh-airport" <?= $valPort === 'riyadh-airport' || $valPort === 'riyadh' ? 'selected' : '' ?>><?= $isEn ? 'King Khalid Int Airport - Riyadh' : 'مطار الملك خالد الدولي - الرياض' ?></option>
              <option value="king-fahd-causeway" <?= $valPort === 'king-fahd-causeway' || $valPort === 'causeway' ? 'selected' : '' ?>><?= $isEn ? 'King Fahd Causeway Customs' : 'جمرك جسر الملك فهد' ?></option>
              <option value="bathaa-port" <?= $valPort === 'bathaa-port' ? 'selected' : '' ?>><?= $isEn ? 'Al-Batha Land Port' : 'جمرك منفذ البطحاء' ?></option>
              <option value="other-port" <?= $valPort === 'other-port' ? 'selected' : '' ?>><?= $isEn ? 'Other Customs Port' : 'منفذ جمركي آخر' ?></option>
            </select>
            <input type="hidden" name="port_name" id="port_name_alias" value="<?= htmlspecialchars($valPort) ?>"/>
          </div>
        </div>

        <!-- Shipment Details Textarea -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-2" for="shipmentDetails"><?= $isEn ? 'Shipment Details, Cargo Type & Quantity' : 'تفاصيل الشحنة ونوع البضاعة وعدد الحاويات/الطرود' ?> <span class="text-sky-600">*</span></label>
          <textarea class="w-full rounded-xl border border-slate-300 focus:border-sky-500 focus:ring focus:ring-sky-200 transition-colors py-3 px-4 text-sm text-slate-800 placeholder-slate-400 leading-relaxed" id="shipmentDetails" name="shipmentDetails" placeholder="<?= $isEn ? 'Specify here: nature of cargo, HS Code if known, container volume (FCL/LCL), and estimated arrival date...' : 'اذكر هنا: طبيعة البضاعة، رمز النظام المنسق إن توفر، حجم وعدد الحاويات (FCL أو LCL)، وتاريخ الوصول المتوقع...' ?>" required rows="4"><?= $valDetails ?></textarea>
          <input type="hidden" name="shipment_details" id="shipment_details_alias" value="<?= $valDetails ?>"/>
        </div>

        <!-- PDF Document Upload Field -->
        <div class="p-4 rounded-2xl bg-slate-50 border border-dashed border-slate-300 hover:border-brand-blue transition-colors">
          <div class="flex items-center justify-between mb-2">
            <label class="block text-xs font-bold text-slate-700" for="attachment">
              <?= $isEn ? 'Detailed Document or Bill of Lading (PDF)' : 'مستند التفاصيل أو بوليصة الشحن (PDF)' ?> <span class="text-xs text-slate-400 font-normal"><?= $isEn ? '(Optional)' : '(اختياري)' ?></span>
            </label>
            <span class="text-[11px] text-slate-400"><?= $isEn ? 'PDF, JPG, PNG (Max 10MB)' : 'PDF, JPG, PNG (حد أقصى 10MB)' ?></span>
          </div>
          <div class="relative flex items-center">
            <input type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png"
                   class="block w-full text-xs text-slate-500 file:mr-0 file:ml-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-[#0284C7] hover:file:bg-[#0284C7] hover:file:text-white transition-all cursor-pointer"/>
          </div>
          <p class="text-[11px] text-slate-500 mt-2">
            <?= $isEn ? 'You can attach the proforma invoice, draft B/L, or packing list for a more accurate cost evaluation.' : 'يمكنك إرفاق الفاتورة المبدئية أو مسودة البوليصة أو ملف المواصفات بصيغة PDF لدراسة أدق للتكاليف.' ?>
          </p>
        </div>

        <!-- Submit Button with Dynamic Feedback -->
        <div class="pt-2">
          <button id="rfq-submit-btn" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white px-8 py-4 rounded-full font-bold text-base shadow-lg shadow-sky-500/25 transition-all duration-200" type="submit">
            <span class="btn-text"><?= $isEn ? 'Submit Quotation Request' : 'إرسال طلب عرض السعر' ?></span>
            <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center btn-icon">
              <svg aria-hidden="true" class="w-4 h-4 transform <?= $isEn ? 'rotate-180' : '-rotate-45' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
              </svg>
            </span>
          </button>
        </div>
      </form>
    </div>

    <!-- Left Column: Official Contact Card & Details -->
    <div class="lg:col-span-5 space-y-6" data-purpose="contact-info-column">
      
      <!-- Official Company Details Card -->
      <div class="bg-white rounded-3xl p-6 sm:p-8 border border-brand-border shadow-sm">
        <div class="flex items-center justify-between pb-6 border-b border-gray-100 mb-6">
          <div>
            <h3 class="text-lg font-bold text-brand-navy"><?= $isEn ? 'Official Contact Information' : 'بيانات التواصل المعتمدة' ?></h3>
            <p class="text-xs text-slate-500 mt-0.5"><?= $isEn ? 'Madar Al-Ard Customs Clearance Est.' : 'مؤسسة مدار الأرض للتخليص الجمركي' ?></p>
          </div>
          <div class="px-2.5 py-1 bg-blue-50 text-brand-blue text-xs font-bold rounded-full">
            <?= $isEn ? ('Official License #' . htmlspecialchars(\Madar\View::setting('license_number', '4082'))) : ('ترخيص رسمي ' . htmlspecialchars(\Madar\View::setting('license_number', '4082'))) ?>
          </div>
        </div>

        <!-- List of Details -->
        <ul class="space-y-5 text-sm">
          <!-- Address -->
          <li class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
              </svg>
            </div>
            <div>
              <span class="block text-xs font-semibold text-slate-400"><?= $isEn ? 'Address & Field Offices' : 'العنوان والمقرات الميدانية' ?></span>
              <span class="font-bold text-brand-navy"><?= htmlspecialchars(\Madar\View::setting('contact_address', $isEn ? 'Kingdom of Saudi Arabia - Dammam' : 'المملكة العربية السعودية، الدمام، طريق الملك عبد العزيز')) ?></span>
              <span class="block text-xs text-slate-500"><?= $isEn ? 'Dammam (Headquarters) • King Abdulaziz Port • Riyadh • Jeddah' : 'الدمام (المقر الرئيسي) • ميناء الملك عبد العزيز • الرياض • جدة' ?></span>
            </div>
          </li>

          <!-- Phone -->
          <li class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
              </svg>
            </div>
            <div>
              <span class="block text-xs font-semibold text-slate-400"><?= $isEn ? 'Unified & Field Phone' : 'الهاتف الموحد والميداني' ?></span>
              <a href="tel:<?= \Madar\View::cleanPhone() ?>" class="font-bold text-brand-navy hover:text-sky-600 transition-colors" dir="ltr">
                <?= htmlspecialchars(\Madar\View::setting('contact_phone', '+966 13 833 0000')) ?>
              </a>
              <span class="block text-xs text-slate-500"><?= $isEn ? 'Available for calls & shipment arrivals' : 'متاح للمكالمات وتنسيق وصول الشحنات' ?></span>
            </div>
          </li>

          <!-- Email -->
          <li class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
              </svg>
            </div>
            <div>
              <span class="block text-xs font-semibold text-slate-400"><?= $isEn ? 'Correspondence & Documents' : 'المراسلات والوثائق' ?></span>
              <a href="mailto:<?= htmlspecialchars(\Madar\View::setting('contact_email', 'info@mdaralard.com')) ?>" class="font-bold text-brand-navy hover:text-sky-600 transition-colors" dir="ltr">
                <?= htmlspecialchars(\Madar\View::setting('contact_email', 'info@mdaralard.com')) ?>
              </a>
              <span class="block text-xs text-slate-500"><?= $isEn ? 'For receiving Bills of Lading, invoices & customs forms' : 'لاستلام بوالص الشحن والفواتير والمستندات' ?></span>
            </div>
          </li>

          <!-- Working Hours -->
          <li class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
              </svg>
            </div>
            <div>
              <span class="block text-xs font-semibold text-slate-400"><?= $isEn ? 'Official Working Hours' : 'أوقات العمل المعتمدة' ?></span>
              <span class="font-bold text-brand-navy"><?= htmlspecialchars(\Madar\View::setting('working_hours', $isEn ? 'Sunday - Thursday: 8:00 AM - 5:00 PM' : 'الأحد - الخميس: 8:00 ص - 5:00 م')) ?></span>
              <span class="block text-xs text-slate-500"><?= $isEn ? 'Field clearance teams at ports operate 24/7' : 'فرق التخليص الميداني بالمنافذ تعمل 24/7' ?></span>
            </div>
          </li>

          <!-- Social Media Channels -->
          <?php $socials = \Madar\View::socialLinks(); ?>
          <?php if (!empty($socials)): ?>
          <li class="pt-4 border-t border-slate-100">
            <span class="block text-xs font-semibold text-slate-400 mb-2.5"><?= $isEn ? 'Official Channels & Platforms:' : 'قنوات التواصل والمنصات الرسمية:' ?></span>
            <div class="flex flex-wrap items-center gap-2">
              <?php foreach ($socials as $s): ?>
                <a href="<?= htmlspecialchars($s['url']) ?>" target="_blank" rel="noopener noreferrer" 
                   class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200/80 text-slate-700 <?= $s['brand_bg'] ?> flex items-center justify-center transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                   title="<?= htmlspecialchars($s['name']) ?>" aria-label="<?= htmlspecialchars($s['name']) ?>">
                  <?= $s['svg'] ?>
                </a>
              <?php endforeach; ?>
            </div>
          </li>
          <?php endif; ?>
        </ul>

        <!-- Fast Track Support Box -->
        <div class="mt-6 pt-6 border-t border-gray-100 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-sky-500 animate-pulse"></span>
            <span class="text-xs font-bold text-brand-navy"><?= $isEn ? 'Fast Response Guarantee' : 'استجابة سريعة للطلبات' ?></span>
          </div>
          <span class="text-xs text-slate-400 font-mono"><?= $isEn ? 'Within 120 Mins' : 'خلال 120 دقيقة' ?></span>
        </div>
      </div>

    </div>

  </div>

  <!-- Interactive Google Maps Section (With User Official Office Location as Default) -->
  <?php if (\Madar\View::isGoogleMapEnabled()): ?>
  <?php
    $officeEmbed = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3432.7639380963824!2d50.1009086!3d26.445825299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e49fc77d442e385%3A0xad5aa80bedacf286!2z2YXZg9iq2Kgg2YXYr9in2LEg2KfZhNin2LHYtiDZhNmE2KrYrtmE2YrYtSDYp9mE2KzZhdix2YPZig!5e1!3m2!1sar!2ssa!4v1796047937501!5m2!1sar!2ssa';
    $officeTitle = $isEn ? 'Main Headquarters - Madar Alard Customs Broker Office' : 'المقر الرئيسي - مكتب مدار الأرض للتخليص الجمركي';
    $officeAddress = $isEn ? 'King Abdulaziz Road, Dammam, Eastern Province, Saudi Arabia' : 'الدمام، طريق الملك عبد العزيز، المنطقة الشرقية، المملكة العربية السعودية';
    $officeExternal = 'https://www.google.com/maps/place/%D9%85%D9%83%D8%AA%D8%A8+%D9%85%D8%AF%D8%A7%D8%B1+%D8%A7%D9%84%D8%A3%D8%B1%D8%B6+%D9%84%D9%84%D8%AA%D8%AE%D9%84%D9%8A%D8%B5+%D8%A7%D9%84%D8%AC%D9%85%D8%B1%D9%83%D9%8A%E2%80%AD/@26.4458253,50.1009086,17z';

    $mapTitle = \Madar\View::setting('google_map_title', $officeTitle);
    $mapAddress = \Madar\View::setting('google_map_address', $officeAddress);
    $mapEmbed = \Madar\View::googleMapEmbedUrl();
  ?>
  <section class="mt-12 sm:mt-16 bg-white rounded-3xl p-6 sm:p-10 border border-brand-border shadow-sm overflow-hidden" data-purpose="interactive-map-section">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-gray-100">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-bold mb-3 border border-sky-100">
          <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
          <span><?= $isEn ? 'Live Interactive Map & Operational Hubs' : 'الخريطة الحية ومواقع المقرات والمنافذ الميدانية' ?></span>
        </div>
        <h2 id="map-display-title" class="text-xl sm:text-2xl font-black text-brand-navy">
          <?= htmlspecialchars($mapTitle) ?>
        </h2>
        <p id="map-display-address" class="text-xs sm:text-sm text-slate-500 mt-1 flex items-center gap-1.5">
          <span class="material-symbols-outlined text-sky-600 text-base">pin_drop</span>
          <span><?= htmlspecialchars($mapAddress) ?></span>
        </p>
      </div>

      <!-- Quick Location Switcher on Map + Direct Google Maps Link -->
      <div class="flex flex-wrap items-center gap-2.5">
        <div class="inline-flex flex-wrap items-center gap-1 bg-slate-100 p-1 rounded-xl text-xs font-bold">
          <!-- Primary Default: Official Office Location -->
          <button type="button" onclick="switchPublicMap('office', '<?= $officeEmbed ?>', '<?= addslashes($officeTitle) ?>', '<?= addslashes($officeAddress) ?>', '<?= $officeExternal ?>')"
                  class="map-port-btn px-3 py-1.5 rounded-lg bg-white text-brand-blue shadow-sm transition-all" data-port="office">
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-sm text-[#0284C7]">domain</span>
              <span><?= $isEn ? 'Main Office' : 'موقع المكتب (الرئيسي)' ?></span>
            </span>
          </button>

          <button type="button" onclick="switchPublicMap('dammam', 'https://maps.google.com/maps?q=King+Abdulaziz+Port+Dammam+Saudi+Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed', '<?= $isEn ? "King Abdulaziz Port - Dammam Terminal" : "المقر الميداني - ميناء الملك عبد العزيز بالدمام" ?>', '<?= $isEn ? "King Faisal Road, Dammam Seaport Gate" : "طريق الملك فيصل، بوابة الميناء الرئيسية، الدمام" ?>', 'https://maps.google.com/?q=King+Abdulaziz+Port+Dammam')"
                  class="map-port-btn px-3 py-1.5 rounded-lg text-slate-600 hover:text-brand-navy transition-all" data-port="dammam">
            <?= $isEn ? 'Dammam Port' : 'ميناء الدمام' ?>
          </button>
          <button type="button" onclick="switchPublicMap('jeddah', 'https://maps.google.com/maps?q=Jeddah+Islamic+Port+Saudi+Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed', '<?= $isEn ? "Jeddah Islamic Port Field Office" : "المكتب الميداني - ميناء جدة الإسلامي" ?>', '<?= $isEn ? "Port Road, Red Sea Gateway, Jeddah" : "طريق الميناء، محطة بوابة البحر الأحمر، جدة" ?>', 'https://maps.google.com/?q=Jeddah+Islamic+Port')"
                  class="map-port-btn px-3 py-1.5 rounded-lg text-slate-600 hover:text-brand-navy transition-all" data-port="jeddah">
            <?= $isEn ? 'Jeddah Port' : 'ميناء جدة' ?>
          </button>
          <button type="button" onclick="switchPublicMap('riyadh', 'https://maps.google.com/maps?q=King+Khalid+International+Airport+Cargo+Village+Riyadh&t=&z=14&ie=UTF8&iwloc=&output=embed', '<?= $isEn ? "Riyadh Airport Cargo Village" : "المكتب الميداني - مطار الملك خالد (الرياض)" ?>', '<?= $isEn ? "Air Cargo Village, King Khalid Airport, Riyadh" : "قرية الشحن الجوي، مطار الملك خالد الدولي، الرياض" ?>', 'https://maps.google.com/?q=King+Khalid+Airport+Cargo')"
                  class="map-port-btn px-3 py-1.5 rounded-lg text-slate-600 hover:text-brand-navy transition-all" data-port="riyadh">
            <?= $isEn ? 'Riyadh Airport' : 'مطار الرياض' ?>
          </button>
          <button type="button" onclick="switchPublicMap('causeway', 'https://maps.google.com/maps?q=King+Fahd+Causeway+Customs+Saudi+Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed', '<?= $isEn ? "King Fahd Causeway Customs" : "المكتب الميداني - جسر الملك فهد" ?>', '<?= $isEn ? "Truck Clearance Plaza, King Fahd Causeway, Khobar" : "منطقة التخليص الجمركي للشاحنات، جسر الملك فهد، الخبر" ?>', 'https://maps.google.com/?q=King+Fahd+Causeway+Customs')"
                  class="map-port-btn px-3 py-1.5 rounded-lg text-slate-600 hover:text-brand-navy transition-all" data-port="causeway">
            <?= $isEn ? 'King Fahd Causeway' : 'جسر الملك فهد' ?>
          </button>
        </div>

        <a id="map-external-link" href="<?= htmlspecialchars(\Madar\View::googleMapExternalUrl()) ?>" target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-md shadow-sky-500/20 transition-all">
          <span class="material-symbols-outlined text-sm">open_in_new</span>
          <span><?= $isEn ? 'Open in Google Maps' : 'فتح في تطبيق جوجل ماب' ?></span>
        </a>
      </div>
    </div>

    <!-- Map Container -->
    <div class="mt-6 relative w-full h-[360px] sm:h-[460px] rounded-2xl overflow-hidden border border-slate-200/90 shadow-inner bg-slate-100">
      <iframe id="public-google-map-frame"
              src="<?= htmlspecialchars($mapEmbed) ?>"
              class="w-full h-full border-0"
              loading="lazy"
              allowfullscreen
              referrerpolicy="no-referrer-when-downgrade">
      </iframe>

      <!-- Floating Badge on Map -->
      <div class="absolute bottom-4 <?= $isEn ? 'left-4' : 'right-4' ?> bg-white/95 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-slate-200/80 shadow-lg flex items-center gap-2.5 text-xs">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
        <?php $quoteLic = htmlspecialchars(\Madar\View::setting('license_number', '4082')); ?>
        <span class="font-bold text-slate-800"><?= $isEn ? "Official Registered Office • ZATCA License {$quoteLic}" : "المقر المعتمد رسمياً • رخصة تخليص جمركي {$quoteLic}" ?></span>
      </div>
    </div>
  </section>

  <script>
    function switchPublicMap(portKey, embedUrl, title, address, externalUrl) {
      const frame = document.getElementById('public-google-map-frame');
      if (frame && embedUrl) frame.src = embedUrl;
      const titleEl = document.getElementById('map-display-title');
      if (titleEl && title) titleEl.textContent = title;
      const addrEl = document.getElementById('map-display-address');
      if (addrEl && address) {
        addrEl.innerHTML = '<span class="material-symbols-outlined text-sky-600 text-base">pin_drop</span> <span>' + address + '</span>';
      }
      const extBtn = document.getElementById('map-external-link');
      if (extBtn && externalUrl) extBtn.href = externalUrl;

      document.querySelectorAll('.map-port-btn').forEach(btn => {
        if (btn.getAttribute('data-port') === portKey) {
          btn.classList.add('bg-white', 'text-brand-blue', 'shadow-sm');
          btn.classList.remove('text-slate-600');
        } else {
          btn.classList.remove('bg-white', 'text-brand-blue', 'shadow-sm');
          btn.classList.add('text-slate-600');
        }
      });
    }

    // Keep hidden aliases in sync
    document.addEventListener('DOMContentLoaded', function() {
      const syncMap = [
        ['fullName', 'client_name_alias'],
        ['companyName', 'company_name_alias'],
        ['serviceType', 'service_type_alias'],
        ['customsPort', 'port_name_alias'],
        ['shipmentDetails', 'shipment_details_alias']
      ];
      syncMap.forEach(([srcId, targetId]) => {
        const src = document.getElementById(srcId);
        const tgt = document.getElementById(targetId);
        if (src && tgt) {
          src.addEventListener('input', () => { tgt.value = src.value; });
          src.addEventListener('change', () => { tgt.value = src.value; });
        }
      });

      const form = document.getElementById('rfq-main-form');
      if (form) {
        form.addEventListener('submit', function() {
          const btn = document.getElementById('rfq-submit-btn');
          if (btn) {
            setTimeout(function() {
              btn.disabled = true;
              btn.classList.add('opacity-80', 'cursor-not-allowed');
              const textSpan = btn.querySelector('.btn-text');
              if (textSpan) textSpan.textContent = '<?= $isEn ? "Submitting Quotation Request..." : "جاري إرسال الطلب وحساب التكاليف..." ?>';
            }, 30);
          }
        });
      }
    });
  </script>
  <?php endif; ?>
</div>
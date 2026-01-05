<?php
// تضمين ملف المكتبة
require_once 'php-email-form/EmailForm.php';

// إنشاء كائن من الفئة EmailForm
$form = new EmailForm();

// تعيين خصائص البريد الإلكتروني
$form->setEmail("bealnweh11@gmail.com"); // استبدل بـ بريدك الإلكتروني
$form->setSubject("New Contact Form Message");
$form->setFrom("noreply@yourdomain.com"); // عنوان البريد المرسل
$form->setSMTPServer("smtp.yourdomain.com"); // خادم الـ SMTP الخاص بك
$form->setSMTPUser("your-smtp-username");
$form->setSMTPPassword("your-smtp-password");
$form->setSMTPPort(587); // أو أي منفذ تستخدمه الخدمة

// إرسال البريد الإلكتروني
if ($form->send()) {
    echo "Thank you for your message. We will get back to you soon!";
} else {
    echo "There was an error sending your message. Please try again.";
}
?>

<?php $pageTitle = 'Registration'; $activePage = 'registration'; require __DIR__ . '/includes/header.php'; ?>
<section class="page-intro wrap"><p class="eyebrow">03 / ONLINE APPLICATION</p><h1>Registration Form<span>.</span></h1><p>Enter your details and submit to view a formatted application summary.</p></section>
<section class="form-wrap wrap">
  <form class="registration-form" action="submit.php" method="post" id="registrationForm">
    <div class="form-heading"><div><p class="eyebrow">APPLICATION DETAILS</p><h2>Student registration</h2></div><span class="required-note">* Required fields</span></div>
    <div class="form-grid">
      <label>Full name <em>*</em><input type="text" name="full_name" required maxlength="80" placeholder="Enter your full name"></label>
      <label>Email address <em>*</em><input type="email" name="email" required maxlength="120" placeholder="name@example.com"></label>
      <label>Phone number <em>*</em><input type="tel" name="phone" required pattern="[0-9+\-\s]{8,16}" placeholder="+91 98765 43210"></label>
      <label>Date of birth<input type="date" name="dob"></label>
      <label>Gender<select name="gender"><option value="">Select an option</option><option>Female</option><option>Male</option><option>Non-binary</option><option>Prefer not to say</option></select></label>
      <label>Course / programme <em>*</em><input type="text" name="course" required maxlength="100" placeholder="e.g. BE Computer Science"></label>
      <label class="full">Institution / college<input type="text" name="institution" maxlength="120" placeholder="Enter your institution"></label>
      <label class="full">Address / additional details<textarea name="address" rows="4" maxlength="500" placeholder="Enter your address or any additional information"></textarea></label>
    </div>
    <label class="consent"><input type="checkbox" name="confirm" value="yes" required> I confirm that the information provided above is accurate.</label>
    <button class="btn btn-primary submit-btn" type="submit">Submit application <span>↗</span></button>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

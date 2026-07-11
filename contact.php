<?php

require_once 'includes/bootstrap.php';

$pageTitle = "Contact Us";

include 'includes/header.php';

?>

<div class="container py-5">

<div class="text-center mb-5">

<h1>Contact MTAA</h1>

<p class="lead">

We're here to help. Get in touch with our team.

</p>

</div>

<div class="row">

<div class="col-lg-7">

<div class="card shadow-sm">

<div class="card-body">

<h3 class="mb-4">

Send us a Message

</h3>

<form
action="send-contact.php"
method="POST">

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Subject</label>

<input
type="text"
name="subject"
class="form-control">

</div>

<div class="mb-3">

<label>Message</label>

<textarea
name="message"
rows="6"
class="form-control"
required></textarea>

</div>

<button
class="btn btn-success">

Send Message

</button>

</form>

</div>

</div>

</div>
<div class="col-lg-5">

<div class="card shadow-sm mb-4">

<div class="card-body">

<h4>

Contact Information

</h4>

<hr>

<p>

📞 +254 700 000 000

</p>

<p>

📧 info@mtaa.co.ke

</p>

<p>

🌍 www.mtaa.co.ke

</p>

<p>

📍 Nairobi, Kenya

</p>

<p>

🕒 Monday - Friday

8:00 AM - 5:00 PM

</p>

</div>

</div>
<div class="card shadow-sm mb-4">

<div class="card-body">

<h4>

Follow Us

</h4>

<hr>

<a href="#" class="btn btn-primary w-100 mb-2">

Facebook

</a>

<a href="#" class="btn btn-info w-100 mb-2">

X (Twitter)

</a>

<a href="#" class="btn btn-danger w-100 mb-2">

Instagram

</a>

<a href="#" class="btn btn-success w-100">

WhatsApp

</a>

</div>

</div>
<div class="card shadow-sm">

<div class="card-body">

<h4>

Find Us

</h4>

<hr>

<iframe
width="100%"
height="300"
style="border:0"
loading="lazy"
allowfullscreen
src="https://maps.google.com/maps?q=Nairobi,Kenya&output=embed">

</iframe>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
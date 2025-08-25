@extends('layout.layout')

@section('content')
    <section class="page-head">
    <h3>Cotact Us</h3>
</section>




<section class="section-lgb contact-us-bg" style="margin-top:20px;">
				<div class="container">
					<div class="row g-0">
						<div class="col-md-12 col-xl-5">
							<div class="pbmit-heading-subheading animation-style2">
								<h4 class="pbmit-subtitle">Contact us</h4>
								<h2>Happy to Answer All
Your Questions</h2>
								<div class="pbmit-heading-desc">
									We carefully screen all of our cleaners, so you can rest assured that <br> your home would receive the absolute highest quality of service <br> providing. 
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 col-xl-6">
									<div class="pbmit-ihbox-style-4">
										<div class="pbmit-ihbox-headingicon">
											<div class="pbmit-ihbox-icon">
												<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
													<i class="pbmit-xclean-icon pbmit-xclean-icon-customer-service"></i>
												</div>
											</div>
											<div class="pbmit-ihbox-contents">
												<h4 class="pbmit-element-subtitle">
													Call Us Anytime
												</h4>
												<h2 class="pbmit-element-title">
													<a href="tel: +91 8134060227">
														<span class="pbmit-button-text"> +91 8134060227</span>
													</a>
												</h2>
											</div>
										</div>
									</div>
								</div>
								<!-- <div class="col-md-12 col-xl-6 pt-xl-0 pt-4">
									<a class="pbmit-btn pbmit-btn-outline" href="#">
										<span class="pbmit-button-content-wrapper">
											<span class="pbmit-button-icon">
												<svg xmlns="http://www.w3.org/2000/svg" width="22.76" height="22.76" viewBox="0 0 22.76 22.76">
													<title>black-arrow</title>
													<path d="M22.34,1A14.67,14.67,0,0,1,12,5.3,14.6,14.6,0,0,1,6.08,4.06,14.68,14.68,0,0,1,1.59,1" transform="translate(-0.29 -0.29)" fill="none" stroke="#000" stroke-width="2"></path>
													<path d="M22.34,1a14.67,14.67,0,0,0,0,20.75" transform="translate(-0.29 -0.29)" fill="none" stroke="#000" stroke-width="2"></path>
													<path d="M22.34,1,1,22.34" transform="translate(-0.29 -0.29)" fill="none" stroke="#000" stroke-width="2"></path>
												</svg>
											</span>
											<span class="pbmit-button-text">Book Free Demo</span>
										</span>
									</a>
								</div> -->
							</div>
						</div>
						<div class="col-md-12 col-xl-7">
							<div class="contact-form-rightbox">
								<form class="contact-form" method="post" id="contact-form" action="https://xclean-demo.pbminfotech.com/html-demo/send-dummy.php" novalidate="novalidate">
									<div class="row">
										<div class="col-md-6">
											<input type="text" class="form-control" placeholder="Your Name" name="name" required="">
										</div>
										<div class="col-md-6">
											<input type="email" class="form-control" placeholder="Your Email" name="email" required="">
										</div>
										<div class="col-md-6">
											<input type="tel" class="form-control" placeholder="Your Phone" name="phone" required="">
										</div>
										<div class="col-md-6">
											<input type="text" class="form-control" placeholder="Subject" name="subject" required="">
										</div>
										<div class="col-md-12">
											<textarea name="message" cols="40" rows="10" class="form-control" placeholder="Message" required=""></textarea>
										</div>
										<div class="col-md-12">
											<div class="form-check">
												<label class="form-check-label">
													<input class="form-check-input" type="checkbox">
													Save my name, email, and website in this browser for the next time I comment.
												</label>
											</div>
										</div>
									</div>
									<button class="pbmit-btn">
										<span class="pbmit-button-content-wrapper">
											<span class="pbmit-button-icon">
												<svg xmlns="http://www.w3.org/2000/svg" width="22.76" height="22.76" viewBox="0 0 22.76 22.76">
													<title>black-arrow</title>
													<path d="M22.34,1A14.67,14.67,0,0,1,12,5.3,14.6,14.6,0,0,1,6.08,4.06,14.68,14.68,0,0,1,1.59,1" transform="translate(-0.29 -0.29)" fill="none" stroke="#000" stroke-width="2"></path>
													<path d="M22.34,1a14.67,14.67,0,0,0,0,20.75" transform="translate(-0.29 -0.29)" fill="none" stroke="#000" stroke-width="2"></path>
													<path d="M22.34,1,1,22.34" transform="translate(-0.29 -0.29)" fill="none" stroke="#000" stroke-width="2"></path>
												</svg>
											</span>
											<span class="pbmit-button-text">Get Cost Estimate</span>
										</span>
									</button>
									<div class="col-md-12 col-lg-12 message-status"></div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</section>
@endsection
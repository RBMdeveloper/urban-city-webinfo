<header class="site-header header-style-1">
			<div class="site-header-menu">
				<div class="pbmit-main-header-area pbmit-bg-color-white">
					<div class="container-fluid">
						<div class="pbmit-header-content d-flex justify-content-between align-items-center">
							<div class="pbmit-logo-menuarea d-flex " >
								<div class="site-branding">
									<h1 class="site-title">
										<a href="{{route('home')}}">
											<img class="logo-img" src="urban-city/uc-logo.jpg" alt="ucservice">
                                            <p class="logo-t">Urban City Service <br> <span>Best home cleaning services</span> </p>
										</a>
									</h1>
								</div>
								<div class="site-navigation">
									<nav class="main-menu navbar-expand-xl navbar-light">
										<div class="navbar-header">
											<!-- Toggle Button --> 
											<button class="navbar-toggler" type="button">
												<i class="pbmit-base-icon-menu-1"></i>
											</button>
										</div>
										<div class="pbmit-mobile-menu-bg"></div>
										<div class="collapse navbar-collapse clearfix show" id="pbmit-menu">
											<div class="pbmit-menu-wrap">
												<span class="closepanel">
													<svg class="qodef-svg--close qodef-m" xmlns="http://www.w3.org/2000/svg" width="20.163" height="20.163" viewBox="0 0 26.163 26.163">
														<rect width="36" height="1" transform="translate(0.707) rotate(45)"></rect>
														<rect width="36" height="1" transform="translate(0 25.456) rotate(-45)"></rect>
													</svg>
												</span>
												<ul class="navigation clearfix">
                                                    <li>
                                                        <a href="{{route('home')}}">Home</a>
                                                    </li>
													<li class="dropdown">
														<a href="#">Pages</a>
														<ul>
															<li>
																<a href="{{route('about')}}">About Us</a>
															</li>
															<li>
																<a href="{{route('terms')}}">Terms & Condition</a>
															</li>
															<li><a href="{{route('contact')}}">Contact Us</a></li>
															</li>
															<li><a href="{{route('gallery.public')}}">Gallery</a></li>
															<li><a href="{{route('allblogs')}}">Gallery</a></li>


																
														</ul>
													</li>
                                                    
													
                                                    
													
													{{-- <li class="dropdown">
														<a href="#">Services</a>
														<ul>
															<li><a href="cleaning-s.php">Cleaning service</a></li>
															<li><a href="appliances-repair.php">Ac and Appliances Repair</a></li>
															<li><a href="electrician-painter-services.php">Electrician, Painter, Plumber, Carpenter service</a></li>
															<li><a href="pestcontrol-service.php">Pestcontrol service</a></li>
															<li><a href="security-service.php">Security Guard and Domestic Helper</a></li>
															<li><a href="housekeeping-service.php">Housekeeping service</a></li>

															
														</ul>
													</li> --}}
													
													@guest
														
													<li><a href="{{route('loginform')}}">login</a></li>
													@endguest
													@auth
													<li><a href="{{route('dashboard')}}">Dashboard</a></li>

													<li>
														<form method="POST" action="{{ route('logout') }}">
															@csrf
															<button type="submit" style="background:none;border:none;color:rgb(0, 0, 0);cursor:pointer;">
																Logout
															</button>
														</form>
													</li>
														

													@endauth
												</ul>
                                                
											</div>
										</div>
									</nav>
								</div>
							</div>
							<div class="pbmit-right-box d-flex align-items-center">


								<div class="pbmit-button-box">
									<div class="pbmit-header-button">
										<a href="tel:+91 8134060227">
											<span class="pbmit-header-button-text-1"> +91 8134060227</span>			
										</a>
									</div>
								</div>
								
							</div>
						</div>
					</div>
				</div>
            </div>
        </header>
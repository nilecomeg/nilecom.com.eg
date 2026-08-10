<div class="newsletter-main pb-2">
        <div class="container-fluid">
            <div class="newsletter">
                <div class="row d-flex align-items-center justify-content-center">
                    <div class="col-lg-7">
                        <h4 class="text-white">Newsletter</h4>
                        <p class="mb-3">Dolor lorem eos dolor duo et eirmod sea. Dolor sit magna
                            rebum clita rebum dolor stet amet justo</p>
                    </div>
                    
                    <div class="col-lg-5">
                        <form id="contact_form" class="newsletter-form">
                        {{ csrf_field() }}
                            <div class="form-group mb-2">
                                <input type="text" name="email" class="form-control form-control-lg" placeholder="Your Email">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary font-weight-bold px-3">Sign Up</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer Start -->
    <div class="footer">
        <div class="container-fluid pt-3 mt-2">
            <div class="row pt-4">
                <div class="col-lg-9 mb-5">
                    <h6 class="mb-4 text-white">
                        It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.
                        <br>
                         The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters,<br> as opposed to using 'Content here, content here', making it look like readable English.
                    </h6>
                    <div class="d-flex justify-content-start">
                        <a class="btn btn-lg btn-secondary btn-lg-square mr-2" href="{{$about->twitter}}"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-lg btn-secondary btn-lg-square mr-2" href="{{$about->facebook}}"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-lg btn-secondary btn-lg-square mr-2" href="{{$about->linkedin}}"><i class="fab fa-linkedin-in"></i></a>
                        <a class="btn btn-lg btn-secondary btn-lg-square mr-2" href="{{$about->instagram}}"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-lg btn-secondary btn-lg-square" href="{{$about->youtube}}"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <ul class="links-footer">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}">Terms and Conditions</a></li>
                        <li><a href="{{ route('advertise') }}">Advertise</a></li>
                      </ul>
                </div>
            </div>
        </div>
        <div class="container-fluid py-2">
            <p class="m-0 text-center">Copyright ©2025 All rights reserved
        </p>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-square back-to-top"><i class="fa fa-arrow-up"></i></a>
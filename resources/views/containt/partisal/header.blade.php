 <!-- Header Top Start -->
 <div class="rs-header-top" style="padding: 0 !important;">
     <h2 class="text-center mt-3">Afanullah High School</h2>
 </div>
 <!-- Header Top End -->

 <!-- Menu Start -->
 <div class="menu-area menu-sticky">
     <div class="container">
         <div class="main-menu">
             <div class="row">
                 <div class="col-sm-12"> 
                     <a class="rs-menu-toggle"><i class="fa fa-bars"></i>Menu</a>
                     <nav class="rs-menu">
                         <ul class="nav-menu" style="text-align: center !important;">
                             <li class="{{Request::is('/') ? 'current_page_item ':''}}menu-item-has-children"> <a
                                     href="{{ route('index') }}" class="home">Home</a>
                             </li>
                             <li class="{{ Request::is('/history') ? 'current_page_item ' : '' }}menu-item-has-children"><a href="">About Us</a>
                                 <ul class="sub-menu">
                                     <!--<li class="menu-item-has-children"><a href="#">At a Glance</a></li>-->
                                     <li class="menu-item-has-children"><a href="{{route('history')}}">History</a></li>
                                     <li class="menu-item-has-children"><a href="{{route('mission')}}">Mission</a></li>
                                     <li class="menu-item-has-children"><a href="{{route('vission')}}">Vission</a></li>
                                     <!--<li class="menu-item-has-children"><a href="#">Achievements</a></li>-->
                                     <!--<li class="menu-item-has-children"><a href="#">News & Events</a></li>-->
                                 </ul>
                             </li>
                             <li class="menu-item-has-children"><a href="#">Administration</a>
                                 <ul class="sub-menu">
                                     <li class="menu-item-has-children"><a href="{{route('chairman')}}">Chairman </a></li>
                                     <li class="menu-item-has-children"><a
                                             href="{{ route('principal') }}">Principal</a>
                                     <li>
                                     <li class="menu-item-has-children"><a
                                             href="{{ route('teacher') }}">Teacher</a>
                                     <li>
                                     <li class="menu-item-has-children"><a href="{{ route('governing_body') }}"">Governing Body</a></li>
                                     
                                     <!--<li class="menu-item-has-children"><a href="{{ route('school.worker.froend') }}" class="home">Staff</a></li>-->
                                     <!--<li class="menu-item-has-children"> <a href="{{ route('alumni') }}">Alumni</a></li>-->
                                     <!--<li class="menu-item-has-children"><a href="#">Massage</a></li>-->
                                     <!--<li class="menu-item-has-children"><a href="#">Infrastructure</a></li>-->
                                     <!--<li class="menu-item-has-children"><a href="#">Achievements</a></li>-->
                                     <!--<li class="menu-item-has-children"><a href="#">News & Events</a></li>-->
                                 </ul>
                             </li>

                             <li class="menu-item-has-children"><a href="#">Academic</a>
                                 <ul class="sub-menu">
                                     <li class="menu-item-has-children"><a href="#">Lesson Plan</a></li>
                                     <li class="menu-item-has-children"><a href="#">Syllabus</a></li>
                                     <li class="menu-item-has-children"><a href="#">Class Routine</a></li>
                                 </ul>
                             </li>

                             <li class="menu-item-has-children"> <a href="#">Admission</a>
                                 <ul class="sub-menu">
                                     <li class="menu-item-has-children"><a href="{{ route('apply_online') }}">Apply Now</a></li>
                                     <li class="menu-item-has-children"><a href="#">Fees & Payment</a></li>
                                     <!--<li class="menu-item-has-children"><a href="#">Scholarships</a></li>-->
                                     <!--<li class="menu-item-has-children"><a href="#">Transfer Procedures</a></li>-->
                                 </ul>
                             </li>

                             <li> <a href="{{ route('gallery') }}" class="home">Gallery</a></li>

                             <li class="menu-item-has-children"><a href="#">Co-curriculum</a>
                                 <ul class="sub-menu">
                                     <li class="menu-item-has-children"><a href="{{ route('club') }}">Club</a></li>
                                     <li class="menu-item-has-children"><a href="{{ route('bncc') }}">BNCC</a></li>
                                     <li class="menu-item-has-children"><a href="{{ route('debate') }}">Debate</a></li>
                                 </ul>
                             </li>
                             <li class="menu-item-has-children"><a href="#">Contact Us</a></li>
                             <li class="menu-item-has-children"><a href="#">Notice</a></li>
                             <li class="menu-item-has-children"><a href="{{route('login')}}">Login</a></li>
                            </ul>
                     </nav> 
                 </div>
             </div>
         </div>
     </div>
 </div> 

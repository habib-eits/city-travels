<div class="vertical-menu">



    <div data-simplebar class="h-100">



        <!--- Sidemenu -->

        <div id="sidebar-menu">

            <!-- Left Menu Start -->

            <ul class="metismenu list-unstyled" id="side-menu">





                <li>

                    <a href="{{ URL('/Dashboard') }}" class="waves-effect">

                        <i class="bx bx-home-circle"></i>

                        <span key="t-dashboards">Dashboards</span>

                    </a>



                </li>






                <li>

                    <a href="{{ URL('/Invoice') }}" class="waves-effect">

                        <i class="mdi mdi-airplane text-success "></i>

                        <span key="t-calendar">Invoice</span>

                    </a>

                </li>


                <li>

                    <a href="{{ route('umrah-invoice-master.index') }}" class="waves-effect">

                        <i class="fas fa-kaaba font-size-16 text-warning "></i>

                        <span key="t-calendar">Voucher</span>

                    </a>

                </li>


                 <li>

                    <a href="{{route('visa-master.index')}}" class="waves-effect">

                        <i class="mdi mdi-passport text-info font-size-22"></i>

                        <span key="t-calendar">Visa Pro</span>

                    </a>

                </li> 
                

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="mdi mdi-shopping-outline"></i>
                        <span key="t-ecommerce">Group Ticket</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li> <a href="{{route('group-ticket-purchase.index')}}" key="t-products">Group Ticket Purchase</a></li>
                        <li> <a href="{{route('group-ticket-sale.index')}}" key="t-products">Group Ticket Sale</a></li>
                        <li> <a href="{{route('group.ticket.register')}}" key="t-products">Group Ticket Search Register</a></li>
                         
                        
       

                    </ul>
                </li> 



                
        


                {{-- <li>

                    <a href="{{URL('/Umrah')}}" class="waves-effect">

                        <i class="fas fa-kaaba font-size-16 "></i>

                        <span key="t-calendar">Umrah Booking</span>

                    </a>

                </li> --}}


                <li>

                    <a href="{{ URL('/Estimate') }}" class="waves-effect">

                        <i class="bx bx-receipt"></i>

                        <span key="t-calendar">Quotation</span>

                    </a>

                </li>






                <li>

                    <a href="{{URL('/Logout')}}" class="waves-effect">

                        <i class="bx bx-power-off"></i>

                        <span key="t-calendar">Logout</span>

                    </a>

                </li>







            </ul>

        </div>

        <!-- Sidebar -->

    </div>

</div>
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a  href="{{ route('employee.dashboard') }}" class="brand-link">
            <img src="{{ asset('front/assets/img/logo.png') }}" alt="AdminLTE Logo"
                class="brand-image img-circle elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">CouponsArena</span>
        </a>

        <div class="sidebar">

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('employee.dashboard') }}" class="nav-link active">
                            <i class="nav-icon fas fa-th"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-ticket-alt"></i>
                            <p>
                                Coupons
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                        
                            
                            <li class="nav-item">
                                <a href="{{ route('employee.coupon.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Coupons</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('employee.coupon.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add New Coupons</p>
                                </a>
                            </li>
                            
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-store-alt"></i>
                            <p>
                                Stores
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            
                            <li class="nav-item">
                                <a href="{{ route('employee.store.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Stores</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('employee.store.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add New Stores</p>
                                </a>
                            </li>
                            
                            
                        </ul>
                    </li>

        

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-blog"></i>
                            <p>
                                Blog
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            
                            
                        <li class="nav-item">
                        <a href="{{ route('employee.blog.index') }}" class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Blog</p>
                        </a>
                        </li>
                            
                            <li class="nav-item">
                                <a href="{{ route('employee.blog.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add New Blog</p>
                                </a>
                            </li>
                        
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-network-wired"></i>
                            <p>
                                Network
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                        
                        <li class="nav-item">
                                <a href="{{ route('employee.network.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Network</p>
                                </a>
                                </li>
                            <li class="nav-item">
                                <a href="{{ route('employee.network.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add New Network</p>
                                </a>
                            </li>
                            
                        </ul>
                    </li>
                
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-list"></i>
                            <p>
                                Categories
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('employee.category.index') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Categories</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('employee.category.create') }}" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Add New Categories</p>
                                </a>
                            </li>
                            
                            
                        </ul>
                    </li>
                    

                </ul>
            </nav>

        </div>

    </aside>
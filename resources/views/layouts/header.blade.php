 <div class="pace  pace-inactive">
      <div class="pace-progress" data-progress-text="100%" data-progress="99" style="transform: translate3d(100%, 0px, 0px);">
        <div class="pace-progress-inner"></div>
      </div>
      <div class="pace-activity"></div>
    </div>
    <div id="page-loader" class="page-loader fade in hide">
      <span class="spinner">Loading...</span>
    </div>
    <div id="page-container" class="fade page-container page-header-fixed page-sidebar-fixed page-with-two-sidebar page-with-footer show">
      <div id="header" class="header navbar navbar-fixed-top navbar-primary" data-current-theme="navbar-success">
        <div class="container-fluid">
          <div class="navbar-header">
            <a href="#" class="navbar-brand">
              <img src="{{ asset('img/ntc.png') }}" class="logo" alt=""> DATABASE LICENSING PROCESSING MANAGEMENT SYSTEM</a>
            <button type="button" class="navbar-toggle" data-click="sidebar-toggled">
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
            </button>
          </div>
          <ul class="nav navbar-nav navbar-right">
            <li class="dropdown">
              <ul class="dropdown-menu dropdown-notification pull-right">
                <li class="notification-item">
                  <a href="javascript:;">
                    <div class="media">
                      <i class="fa fa-exclamation-triangle"></i>
                    </div>
                    <div class="message"></div>
                    <div class="option" data-toggle="tooltip" data-title="Mark as Read" data-click="set-message-status" data-status="unread" data-container="body" data-original-title="" title="">
                      <i class="fa fa-circle"></i>
                    </div>
                  </a>
                </li>
                <li class="notification-item">
                  <a href="javascript:;">
                    <div class="media">
                      <img src="./styles/user_1.jpg" alt="">
                    </div>
                    <div class="message"></div>
                    <div class="option read" data-toggle="tooltip" data-title="Mark as Unread" data-click="set-message-status" data-status="read" data-container="body" data-original-title="" title="">
                      <i class="fa fa-circle"></i>
                    </div>
                  </a>
                </li>
                <li class="notification-item">
                  <a href="javascript:;">
                    <div class="media">
                      <img src="" alt="">
                    </div>
                    <div class="message">
                      <div class="time"></div>
                    </div>
                    <div class="option read" data-toggle="tooltip" data-title="Mark as Unread" data-click="set-message-status" data-status="read" data-container="body" data-original-title="" title="">
                      <i class="fa fa-circle"></i>
                    </div>
                  </a>
                </li>
                <li class="notification-item">
                  <a href="javascript:;">
                    <div class="media">
                      <i class="fa fa-user-plus media-object"></i>
                    </div>
                    <div class="message">
                      <h6 class="title"> New User Registered</h6>
                      <div class="time">1 hour ago</div>
                    </div>
                    <div class="option read" data-toggle="tooltip" data-title="Mark as Unread" data-click="set-message-status" data-status="read" data-container="body" data-original-title="" title="">
                      <i class="fa fa-circle"></i>
                    </div>
                  </a>
                </li>
                <li class="notification-item">
                  <a href="javascript:;">
                    <div class="media bg-success">
                      <i class="fa fa-credit-card"></i>
                    </div>
                    <div class="message">
                      <h6 class="title"> New Item Sold</h6>
                      <div class="time">2 hour ago</div>
                    </div>
                    <div class="option read" data-toggle="tooltip" data-title="Mark as Read" data-click="set-message-status" data-status="read" data-container="body" data-original-title="" title="">
                      <i class="fa fa-circle"></i>
                    </div>
                  </a>
                </li>
                <li class="dropdown-footer text-center">
                  <a href="javascript:;">View more</a>
                </li>
              </ul>
            </li>
            <li class="dropdown navbar-user">
              <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                <span class="image">
                  <img src="{{ asset('img/fabulousdude.png') }}" alt="">
                </span>
                <span class="hidden-xs">{{ auth()->user()->name }}</span>
                <b class="caret"></b>
              </a>
              <ul class="dropdown-menu pull-right">
                <li>
                  <a href="/settings">Setting</a>
                </li>
                <li class="divider"></li>
                <li>
              <a href="/logout" onclick="event.preventDefault(); 
               document.getElementById('logout-form').submit();" class="dropdown-item">
              Logout
            </a>
              <form id="logout-form" action="/logout" method="POST" style="display: none;">
               {{ csrf_field() }}
            </form>
                </li>
              </ul>
            </li>
            <li></li>
          </ul>
        </div>
      </div>
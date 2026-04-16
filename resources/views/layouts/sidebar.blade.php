 <div id="sidebar" class="sidebar" data-current-highlight="" data-current-theme="">
        <div class="slimScrollDiv" style="position: relative; overflow: hidden; width: auto; height: 100%;">
          <div data-scrollbar="true" data-height="100%" data-init="true" style="overflow: hidden; width: auto; height: 100%;">
            <ul class="nav">
              <li class="nav-user">
                <div class="image">
                  <img src="{{ asset('img/fabulousdude.png') }}" alt="">
                </div>
                <div class="info">
                  <div class="name dropdown">
                    <a href="javascript:;" data-toggle="dropdown">{{ auth()->user()->name }} </a>
                  </div>
                  <div class="position">
                     @if (auth()->user()->name == 'DAD')
                     Administrator
                     @else 
                       Processor
                     @endif
                   
                  </div>
                </div>
              </li>
              <li class="nav-header">Navigation</li>
              <li class="has-sub {{ Request::is('/') ? 'active' : '' }}">
                <a href="/">
                  <i class="fa fa-home"></i>
                  <span>DASHBOARD</span>
                </a>
              @if (auth()->user()->name == 'DAD')
              <li class="has-sub {{ Request::is('users') ? 'active' : '' }} ">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-users"></i>
                  <span>USERS </span>
                </a>
                <ul class="sub-menu">
                  <li class="has-sub">
                    <a href="/users">User lists</a>
                  </li>
                  <li>
                    </a>
                  </li>
                </ul>
              </li>
              @endif
              <li class="has-sub  {{ Request::is('rsl') ? 'active' : '' }} {{ Request::is('land-mobiles/new-process') ? 'active' : '' }}  ">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-list"></i>
                  <span>FX LAND MOBILE </span>
                </a>
                <ul class="sub-menu">
                  <li class="has-sub {{ Request::is('land-mobiles/new-process') ? 'active' : '' }} ">
                    <a href="/land-mobiles/new-process">NEW</a>
                  </li>
                   <li class="has-sub {{ Request::is('rsl') ? 'active' : '' }}  ">
                    <a href="/rsl">FX Land Mobile</a>
                  </li>
                  
                  <li>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="has-sub  {{ Request::is('purchase') ? 'active' : '' }}  {{ Request::is('purchase/new-process') ? 'active' : '' }}">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-book"></i>
                  <span>PURCHASE </span>
                </a>
                <ul class="sub-menu">
                  <li class="has-sub {{ Request::is('purchase/new-process') ? 'active' : '' }} ">
                    <a href="/purchase/new-process">NEW</a>
                  </li>
                  <li class="has-sub {{ Request::is('purchase') ? 'active' : '' }} ">
                    <a href="/purchase">Purchase</a>
                  </li>
                 
                  <li>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="has-sub {{ Request::is('rlms/new-process') ? 'active' : '' }} {{ Request::is('rlms') ? 'active' : '' }}   ">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-file-text-o"></i>
                  <span>RLM </span>
                </a>
                <ul class="sub-menu">
                  <li class="has-sub {{ Request::is('rlms/new-process') ? 'active' : '' }}  ">
                    <a href="/rlms/new-process"> NEW </a>
                  </li>
                  <li class="has-sub {{ Request::is('rlms') ? 'active' : '' }}  ">
                    <a href="/rlms">RLM lists</a>
                  </li>
                  <li>
                    </a>
                  </li>
                </ul>
              </li>

              <li class="has-sub {{ Request::is('amateurs') ? 'active' : '' }}   {{ Request::is('amateur/new-process') ? 'active' : '' }}">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-file"></i>
                  <span>AMATEUR </span>
                </a>
                <ul class="sub-menu">
                  <li class="has-sub {{ Request::is('amateur/new-process') ? 'active' : '' }} ">
                    <a href="/amateur/new-process"> NEW </a>
                  </li>  
                  <li class="has-sub {{ Request::is('amateurs') ? 'active' : '' }} ">
                    <a href="/amateurs"> Amateur </a>
                  </li>
                  <li>
                    </a>
                  </li>
                </ul>
              </li>


                <li class="has-sub {{ Request::is('mobile-phones') ? 'active' : '' }}  {{ Request::is('mobile-phones/new-process') ? 'active' : '' }}  ">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-th-list"></i>
                  <span>MOBILE PHONE </span>
                </a>
                <ul class="sub-menu">
                  <li class="has-sub {{ Request::is('mobile-phones/new-process') ? 'active' : '' }}  ">
                    <a href="/mobile-phones/new-process"> NEW </a>
                  </li>
                  <li class="has-sub {{ Request::is('mobile-phones') ? 'active' : '' }}  ">
                    <a href="/mobile-phones"> Mobile Phone </a>
                  </li>
                  <li>
                    </a>
                  </li>
                </ul>
              </li>

                <li class="has-sub {{ Request::is('ships') ? 'active' : '' }}  ">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-ship"></i>
                  <span>SHIP </span>
                </a>
                <ul class="sub-menu">
                  <li class="has-sub{{ Request::is('ships') ? 'active' : '' }}    ">
                    <a href="/ships/create"> NEW </a>
                  </li>
                  <li class="has-sub{{ Request::is('ships') ? 'active' : '' }}    ">
                    <a href="/ships"> Ship </a>
                  </li>
                  <li>
                    </a>
                  </li>
                </ul>
              </li>

                <li class="has-sub {{ Request::is('aircraft/create') ? 'active' : '' }}  {{ Request::is('aircrafts') ? 'active' : '' }}  ">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-plane"></i>
                  <span>AIRCRAFT </span>
                </a>
                <ul class="sub-menu">
                  <li class="has-sub {{ Request::is('aircraft/create') ? 'active' : '' }}">
                    <a href="/aircraft/create"> NEW </a>
                  </li>

                  <li class="has-sub {{ Request::is('aircrafts') ? 'active' : '' }}">
                    <a href="/aircrafts"> Aircraft </a>
                  </li>
                  <li>
                    </a>
                  </li>
                </ul>
              </li>

                <li class="has-sub {{ Request::is('wdn') ? 'active' : '' }}  ">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-file-text"></i>
                  <span>WDN </span>
                </a>
                <ul class="sub-menu">
                  <li class="has-sub  ">
                    <a href="/wdn/create"> NEW </a>
                  </li>

                  <li class="has-sub {{ Request::is('wdn') ? 'active' : '' }}  ">
                    <a href="/wdn"> Wdn </a>
                  </li>
                  <li>
                    </a>
                  </li>
                </ul>
              </li>

                <li class="has-sub {{ Request::is('roc/new-process') ? 'active' : '' }} {{ Request::is('roc') ? 'active' : '' }}">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-th"></i>
                  <span>ROC-COMM'l/GOV'T </span>
                </a>
                <ul class="sub-menu">
                  
                  <li class="has-sub{{ Request::is('roc/new-process') ? 'active' : '' }}  ">
                    <a href="/roc/new-process"  > NEW </a>
                  </li>

                  <li class="has-sub{{ Request::is('roc') ? 'active' : '' }}  ">
                    <a href="/roc" > Roc-Comm' / Gov't </a>
                  </li>
                  <li>
                    </a>
                  </li>
                </ul>
              </li>


               <li class="has-sub {{ Request::is('land-mobile') ? 'active' : '' }} ">
                <a href="javascript:;">
                  <b class="caret pull-right"></b>
                  <i class="fa fa-download"></i>
                  <span>EXPORT DATA </span>
                </a>
                <ul class="sub-menu">
                  
                  <li class="has-sub{{ Request::is('land-mobile') ? 'active' : '' }}  ">
                    <a href="/land-mobile"  > LAND MOBILE </a>
                  </li>
 
                  <li>
                    </a>
                  </li>
                </ul>
              </li>


              <li class="divider has-minify-btn">
                <a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify">
                  <i class="fa fa-angle-left"></i>
                </a>
              </li>
            </ul>
            </li>
            </ul>
          </div>
          <div class="slimScrollBar" style="background: rgb(0, 0, 0); width: 7px; position: absolute; top: 0px; opacity: 0.4; display: none; border-radius: 7px; z-index: 99; right: 1px; height: 605.493px;"></div>
          <div class="slimScrollRail" style="width: 7px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51); opacity: 0.2; z-index: 90; right: 1px;"></div>
        </div>
      </div>
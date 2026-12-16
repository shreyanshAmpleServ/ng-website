<!-- Mobile Header -->
<div class="wsmobileheader clearfix">
    <a id="wsnavtoggle" class="wsanimated-arrow"><span></span></a>
    <span class="smllogo" onclick="window.location='{{ route("home") }}'"><img src="{{ getCompanyLogoUrl() }}" style="width: 53px;" /></span>
    <!-- <a href="tel:123456789" class="callusbtn"><i class="fas fa-phone"></i></a> -->
</div>

<!-- Mobile Header -->
<!-- <div class="header-top">
    <div class="items-center justify-between hidden mx-auto md:flex max-w-7xl md:justify-start">
        <div class="flex justify-between w-full px-4 py-2 border-b sm:px-6 sm:py-3 lg:px-8 border-b-gray-50">
            <div>
                <a class="flex mb-0 text-sm font-normal leading-relaxed text-gray-500 hover:text-gray-700 more-link" href="">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" name="book" class="mr-2  text-gray-500" fill="currentColor" height="20" width="20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M14.983 1.815a1 1 0 0 1-.798 1.168zl-1.168-.798a1 1 0 0 1 1.168.798m-1.168-.798 1.168.798-.798 1.168-.28.053a624 624 0 0 0-3.091.592c-1.164.226-2.345.46-3.148.63l1.018.56 7.257-1.377A3 3 0 0 1 19.5 6.388v12.816a3 3 0 0 1-2.431 2.946 1985 1985 0 0 0-5.581 1.086l-.528.106c-.803.165-1.618.305-2.442.305h-.069l-.067-.01a4 4 0 0 1-1.042-.302c-.612-.267-1.778-.964-2.386-1.334A1.98 1.98 0 0 1 4 20.307V5.534c0-.704.205-1.405.659-1.976a3 3 0 0 1 1.573-1.022c.546-.151 2.476-.536 4.2-.871a613 613 0 0 1 3.1-.594zM7.518 6.46 6 5.626v14.67c.433.264 1.03.62 1.518.888V6.459Zm2 15.11c.312-.038.596-.084.731-.119.31-.08 4.218-.835 6.441-1.264.47-.09.81-.501.81-.982V6.388a1 1 0 0 0-1.186-.982l-6.796 1.29v14.873ZM16.98 8.804a1 1 0 0 1-.785 1.177l-5 1a1 1 0 0 1-.392-1.962l5-1a1 1 0 0 1 1.177.785" clip-rule="evenodd"></path>
                    </svg>
                    Guide for Managing Maintenance
                </a>
            </div>
            <div>
                <ul class="flex mb-0">
                    <li class="ml-4">
                        <a href="" class="text-sm more-link"><i class="fas fa-sign-in-alt" style="padding-right: 5px; line-height: 20px;"></i> Log In</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div> -->

<div class="wsmainfull clearfix">
    <div class="wsmainwp clearfix d-lg-flex justify-content-lg-end">
        <!--Main Menu HTML Code-->
        <div class="desktoplogo pl-lg-4"><a href="{{ route('home') }}"> <img src="{{ getCompanyLogoUrl() }}" alt="" style="height: 55px;"></a></div>
        <nav class="wsmenu clearfix d-lg-flex justify-content-lg-between">
            <ul class="wsmenu-list ">
                @php $homeSvgOrIcon = getGlobalEntity('home_menu_svg_or_icon'); @endphp

                <li aria-haspopup="true">
                    <a href="{{ route('home') }}" class="d-block d-lg-flex justify-center items-center gap-2">
                        @if (empty($homeSvgOrIcon))
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" name="webinar" class="" fill="currentColor" height="20" width="20" aria-hidden="true">
                                <path d="M14 9a2 2 0 1 1-4 0 2 2 0 0 1 4 0"></path>
                                <path fill-rule="evenodd" d="M3 7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v6a4 4 0 0 1-4 4h-4v2h3a1 1 0 1 1 0 2H8a1 1 0 1 1 0-2h3v-2H7a4 4 0 0 1-4-4zm5.126 8a4.002 4.002 0 0 1 7.748 0H17a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2z" clip-rule="evenodd"></path>
                            </svg>
                        @else
                            {!! markdownToHTML($homeSvgOrIcon) !!}
                        @endif

                        <span id="header-home-icon">Home</span>
                        <!-- <span id="header-home-icon" style="margin-left:8px">Home</span> -->
                    </a>
                </li>

                @foreach($headerBuildTreeResponse as $category)
                    @php
                        $categoryLevel = 1; 

                        if (! empty($category['children'])) {
                            $categoryLevel = 2;
                        }
                    @endphp
                    
                    @if ($categoryLevel === 1)
                        <li aria-haspopup="true">
                            <a href="{{ route('menu', $category['slug']) }}" class="d-block d-lg-flex justify-center items-center gap-2">
                                <!-- Icon -->
                                @if (! empty($category['svgOrIconTag']))
                                    {!! $category['svgOrIconTag'] !!}
                                @endif

                                {{ $category['name'] ?? '' }}
                            </a>
                        </li>
                    @endif

                    @if ($categoryLevel === 2)
                        @php
                            $chunkSize = ceil(count($category['children']) / 4);

                            $chunkChildrenArray = array_chunk($category['children'], $chunkSize);
                        @endphp
                        <li aria-haspopup="true">
                            <a href="javascript:void(0)" class="d-block d-lg-flex justify-center items-center gap-2">
                                <!-- Icon -->
                                @if (! empty($category['svgOrIconTag'])) {!! $category['svgOrIconTag'] !!} @endif
                                {{ $category['name'] ?? '' }}
                            </a>

                            <div class="wsmegamenu clearfix">
                                <div class="container-fluid">
                                    <div class="row">
                                        @foreach($chunkChildrenArray as $chunkChildren)
                                            <ul class="col-lg-3 col-md-12 col-xs-12 link-list">
                                                <!-- <li class="title"></li> -->
                                                @foreach($chunkChildren as $subChunkChildren)
                                                    <li class="flow-root">
                                                        <a class="link" data-headlessui-state="open" href="{{ route('menu', $category['slug'] . '/' . $subChunkChildren['slug']) }}">
                                                            <span class="flex">
                                                                <!-- Icon -->
                                                                @if (! empty($subChunkChildren['svgOrIconTag']))
                                                                    {!! $subChunkChildren['svgOrIconTag'] !!}
                                                                @endif

                                                                <span class="link-name {{ empty($subChunkChildren['svgOrIconTag']) ? ' ml-0' : '' }}" > {{ $subChunkChildren['name'] ?? ''}}</span>
                                                            </span>

                                                            @if (! empty($subChunkChildren['description'])) <div class="link-description">{{ $subChunkChildren['description'] }}</div> @endif
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endif
                @endforeach

                <!-- <li aria-haspopup="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 2048 2048"><path fill="#000000" d="M2048 512v1536H0V512h517q-2-16-3-32t-2-32q0-93 35-174t96-143t142-96T960 0q93 0 174 35t143 96t96 142t35 175q0 16-1 32t-4 32h645zM960 128q-66 0-124 25t-102 69t-69 102t-25 124q0 66 25 124t68 102t102 69t125 25q66 0 124-25t101-68t69-102t26-125q0-66-25-124t-69-101t-102-69t-124-26zm960 512h-555q-25 52-62 97t-85 77q103 40 186 106t140 152t89 188t31 212v64h-128v-64q0-123-44-228t-121-183t-182-121t-229-44q-111 0-210 38t-176 107t-126 162t-61 205h648l-230-230l91-90l384 384l-384 384l-91-90l230-230H256v-64q0-110 31-211t90-187t141-152t185-107q-98-69-148-175H128v1280h1792V640z"/></svg>

                    <a href="{{ route('menu', $category['slug']) }}" class="d-block d-lg-flex justify-center items-center gap-2">
                        On Boarding
                    </a>
                </li> -->
            </ul>
                    
            <div class="align-content-center text-center position-relative ml-lg-5 mr-2" id="header-contact-us">
                <a style="border-radius: 77px; padding: 8px 22px 8px 22px;"
                    href="{{ route('contact_form') }}"
                    class="btn theme-default-outline-btn disable-focus"
                >
                    <i class="fas fa-phone"></i> Contact Us
                </a>
            </div>

            @if (session()->has('on_boarding_auth_token'))
                <div class="align-content-center text-center position-relative"  id="header-on-boarding">
                    <button type="button" class="btn theme-gradient-btn dropdown-toggle disable-focus" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 77px; padding: 8px 22px 8px 22px; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">
                    <!-- <i class="fas fa-user-circle"></i> {{ onBoardingUser('username') }} -->
                    <i class="fas fa-user-circle"></i> Profile
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item no-active default-hover" href="{{ route('on_boarding') }}" style="color: #665c5c !important;"><i class="fas fa-users"></i> On Boarding</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item no-active default-hover " href="{{ route('on_boarding_logout') }}" style="color: #665c5c !important;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            @else
                <div class="align-content-center text-center position-relative" id="header-on-boarding">
                    <a
                        href="{{ route('on_boarding') }}"
                        class="btn theme-gradient-btn disable-focus"
                        style="border-radius: 77px; padding: 8px 22px 8px 22px;"
                    >
                        <i class="fas fa-users"></i> On Boarding
                    </a>
                </div>
            @endif
        </nav>
        <!--Menu HTML Code-->
    </div>
</div>




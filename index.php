  <?php include('includes/header.php') ?>
  <section class="bg-[#0a081d] py-4 bg-[url('assets/images/banner-bg.png')] bg-cover">
      <?php include('includes/navbar.php') ?>
      <section class="lg:py-[30px] py-[15px]">
          <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
              <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
                  <div class="sm:col-span-10 col-span-12">
                      <h1 class="text-[#FFFFFF] bold xl:text-[110px] lg:text-[80px] md:text-[70px] text-[45px] text-start leading-[1.1] inline-block relative">Every Story
                          <img class="inline-block xl:w-[400px] lg:w-[300px] sm:w-[200px] w-[120px]" src="assets/images/main-arrow.png" alt="">
                          <img src="assets/images/shade.png" class="absolute xl:top-[-120px] top-[-80px] xl:right-20 right-5 xl:w-[350px] md:w-[250px] w-[200px] sm:block hidden opacity-60" alt="">
                      </h1>
                      <h1 class="text-[#FFFFFF] bold xl:text-[110px] lg:text-[80px] md:text-[70px] text-[45px] text-start leading-[1.1] inline-block">
                          <span class="block">Every Idea</span> in Every Format!
                      </h1>
                  </div>
                  <div class="sm:col-span-2 col-span-12 sm:block hidden">
                  </div>
                  <div class="md:col-span-4 sm:col-span-6 col-span-12">
                      <p class="text-[#FFFFFF] lg:text-[18px] md:text-[16px] text-[14px] lg:pb-4 pb-2 regular">
                          Looking for Professional eBook Writers to complete your next masterpiece? Look no further! At The Nation Publisher, we excel in generating exceptional content across all genres. Our secret? Thorough research, innovative ideas, and top-notch formatting that ensure captivating writing pieces for every client.</p>
                      <img src="assets/images/arrow.png" class="" alt="">
                  </div>
                  <div class="sm:col-span-5 col-span-12 mx-auto w-full">
                      <img src="assets/images/book-design-new.png?v=2" class="sm:w-[70%] w-full mx-auto" alt="">
                  </div>
                  <div class="md:col-span-3 col-span-6">
                      <a href="javascript:;" onclick="openModal('popup-global')" class="start-btn hover:scale-110 block bg-[#B12130] rounded-full md:h-[170px] h-[120px] md:w-[170px] w-[120px] flex items-center flex-col justify-center gap-2">
                          <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="22" height="22" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                              <g>
                                  <path fill="#fefefe" d="M8 7a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v8a1 1 0 1 1-2 0V9.414l-8.293 8.293a1 1 0 0 1-1.414-1.414L14.586 8H9a1 1 0 0 1-1-1z" opacity="1" data-original="#000000" class=""></path>
                              </g>
                          </svg>
                          <h2 class="text-center leading-[1.2] text-[#FFFFFF] md:text-[16px] text-[12px]">Explore <span class="block">More</span></h2>
                      </a>
                  </div>
                  <div class="md:col-span-12 col-span-6 sm:ml-0 ml-auto">
                      <div class="flex items-center lg:gap-4 gap-2 lg:mb-4 mb-2">
                          <img class="lg:w-[100px] sm:w-[80px] w-[60px]" src="assets/images/clients.png?v=1" alt="">
                          <h2 class="text-[#FFFFFF] medium leading-[1.2] lg:text-[14px] sm:text-[12px] text-[10px]">858+ Happy <span class="block">Clients</span></h2>
                      </div>
                  </div>
                  <div class="col-span-12 w-full lg:w-8/12 ">
                      <form action="send.php" method="post" class="">
                          <div class="grid grid-cols-12 items-center gap-2 h-full mx-auto bg-[#FFFFFF] rounded-[6px] overflow-hidden">
                              <div class="sm:col-span-3 col-span-6">
                                  <input name="name" type="text" placeholder="Enter Full Name" class="py-3.5 w-full medium  lg:text-[16px] sm:text-[14px] text-[12px] sm:h-[44px] h-[38px] lg:px-2.5 px-2 border-none rounded-full bg-[#FFFFFF] focus:outline-none placeholeder:text-[#757575]" required="">
                              </div>
                              <div class="sm:col-span-3 col-span-6">
                                  <input name="phone_number" type="number" placeholder="Phone Number" class="py-3.5 w-full medium  lg:text-[16px] sm:text-[14px] text-[12px] sm:h-[44px] h-[38px] lg:px-2.5 px-2 border-none rounded-full bg-[#FFFFFF] focus:outline-none placeholeder:text-[#757575]" required="">
                              </div>
                              <div class="sm:col-span-3 col-span-12">
                                  <input name="email" type="email" placeholder="Enter Email" class="py-3.5 w-full medium  lg:text-[16px] sm:text-[14px] text-[12px] sm:h-[44px] h-[38px] lg:px-2.5 px-2 border-none rounded-full bg-[#FFFFFF] focus:outline-none placeholeder:text-[#757575]" required="">
                              </div>
                              <div class="sm:col-span-3 col-span-12 text-center bg-[#B12130] h-full">
                                  <button type="submit" class="cursor-pointer bg-[#B12130] border border-[#B12130] sm:py-3.5 py-1.5 text-[#FFFFFF] medium w-full" aria-label="Submit">Submit</button>
                              </div>
                          </div>
                      </form>
                      <p class="text-[#FFFFFF] light text-[12px] lg:pt-6 pt-4">We're here to help you get digital foot prints.</p>
                  </div>
              </div>
          </div>
      </section>
  </section>
  <section>
      <img src="assets/images/banner-bottom-img.png" alt="">
  </section>
  <section class="lg:py-[30px] py-[15px] relative z-[0] overflow-hidden">
      <img class="sm:block hidden absolute right-0 bottom-0 md:w-[260px] w-[230px] z-[-1]" src="assets/images/particle-right.png?v=1" alt="">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="col-span-12">
                  <p class="text-[#B12130] lg:text-[20px] md:text-[18px] text-[16px] text-center medium mb-3">
                      Global Reach for Our Authors
                  </p>
                  <h2 class="text-[#000] lg:text-[40px] md:text-[35px] text-[30px] text-center leading-[1.1] bold">
                      Our Authors' Books can be found
                      <span class="lg:block">just about everywhere...</span>
                  </h2>
              </div>
          </div>
      </div>
  </section>
  <section class="lg:py-[30px] py-[15px]">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12">
              <div class="col-span-12">
                  <?php include('includes/slider.php') ?>
              </div>
          </div>
      </div>
  </section>
  <section class="lg:py-[30px] py-[15px] bg-[#F5F5F5]">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="sm:col-span-7 col-span-12 h-full">
                  <div class="bg-[#000]  rounded-[20px] h-full counter">
                      <div class="grid grid-cols-12 items-center gap-4">
                          <div class="md:col-span-7 col-span-12">
                              <img src="assets/images/weoffer.png" class="h-full" alt="">
                          </div>
                          <div class="md:col-span-5 col-span-12 lg:p-6 p-4">
                              <div class="flex flex-row items-end counter">
                                  <p class="counter-value text-[#fff] lg:text-[50px] text-[40px] medium counter-value" data-count="984">0</p>
                                  <p class="text-[#fff] lg:text-[50px] text-[40px] medium">
                                      +
                                  </p>
                              </div>
                              <p class="text-[#fff] lg:text-[18px] text-[16px] semi-bold">
                                  Projects Completed
                              </p>
                              <div class="bg-[#fff] h-[1px] w-full my-3"></div>
                              <p class="text-[#fff] lg:text-[18px] md:text-[16px] text-[14px] regular">
                                  We assure you of the timely execution of the client's project.
                              </p>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="sm:col-span-5 col-span-12 h-full">
                  <div class="bg-[#B12130] lg:p-6 p-4 rounded-[20px] h-full counter">
                      <p class="text-[#fff] lg:text-[25px] text-[20px] semi-bold leading-[1.1] max-w-[250px]">
                          Compare The Nation Publisher Services
                      </p>
                      <div class="bg-[#fff] h-[1px] w-full my-3"></div>
                      <div class="flex flex-wrap items-center justify-between gap-4">
                          <div>
                              <img src="assets/images/clients-2.png" class="h-full" alt="">
                          </div>
                          <p class="text-[#fff] lg:text-[18px] md:text-[16px] text-[14px] regular">
                              We offer everything you need to professionally write, publish, and market your non-fiction book.
                          </p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <?php include('includes/portfolio.php') ?>
  <section class="lg:py-[30px] py-[15px] 2xl:px-0 px-2 bg-[#f5f5f5]">
      <div class="max-w-[1280px] mx-auto ">
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="md:col-span-6 col-span-12">
                  <p class="text-[#B12130] lg:text-[20px] md:text-[18px] text-[16px] medium mb-3">
                      ABOUT COMPANY
                  </p>
                  <h2 class="text-[#000] lg:text-[40px] md:text-[35px] text-[30px] leading-[1.1] bold lg:mb-6 mb-3">
                      What is The Nation Publishers?
                  </h2>
                  <div class="relative">
                      <p class="pl-5 before:absolute before:bg-[#000] before:top-0 before:left-0 before:h-full before:w-[2px] text-[#000] lg:text-[18px] md:text-[16px] text-[14px] regular lg:mb-6 mb-3">
                          Every great advancement is born out of a fascinating work of imagination. We, at The Nation Publishers, will take that step forward for you. Every story deserves to be told and heard. Therefore, we invite you to experience the work of industry's most professional yet extremely innovative ghostwriters, all under one roof.
                      </p>
                      <p class="pl-5 before:absolute before:bg-[#000] before:top-0 before:left-0 before:h-full before:w-[2px] text-[#000] lg:text-[18px] md:text-[16px] text-[14px] regular lg:mb-6 mb-3">
                          We have a track record of delivering thousands of successful publications – meticulously written, edited, designed and published. Many of the published works we have done for our clients have created a buzz in the literary sphere and ranked among the best sellers. The Nation Publishers is the perfect choice to put your ideas on paper. We have writers who can help you tell your story, in any genre, from fiction to nonfiction.</p>
                  </div>
                  <div class="flex flex-wrap gap-3 justify-between items-center counter">
                      <div>
                          <div class="flex flex-row items-end">
                              <p class="counter-value text-[#000] lg:text-[30px] text-[25px] semi-bold " data-count="984">0</p>
                              <p class="text-[#000] lg:text-[30px] text-[25px] semi-bold">
                                  +
                              </p>
                          </div>
                          <p class="text-[#000] lg:text-[14px] text-[12px] medium">
                              Projects Completed
                          </p>
                      </div>
                      <div class="counter">
                          <div class="flex flex-row items-end">
                              <p class="counter-value text-[#000] lg:text-[30px] text-[25px] semi-bold " data-count="9">0</p>
                              <p class="text-[#000] lg:text-[30px] text-[25px] semi-bold">
                                  +
                              </p>
                          </div>
                          <p class="text-[#000] lg:text-[14px] text-[12px] medium">
                              Years of Experience
                          </p>
                      </div>
                      <div>
                          <div class="flex flex-row items-end">
                              <p class="counter-value text-[#000] lg:text-[30px] text-[25px] semi-bold " data-count="858">0</p>
                              <p class="text-[#000] lg:text-[30px] text-[25px] semi-bold">
                                  +
                              </p>
                          </div>
                          <p class="text-[#000] lg:text-[14px] text-[12px] medium">
                              Happy Clients
                          </p>
                      </div>
                  </div>
                  <div class="flex items-center gap-4 lg:mt-6 mt-4 flex-wrap">
                      <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              Explor More</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              Explor More</span>
                      </a>
                  </div>
              </div>
              <div class="md:col-span-6 col-span-12">
                  <img src="assets/images/Ghost-Writing-Services.png" alt="">
              </div>
          </div>
      </div>
  </section>
  <section class="lg:py-[30px] py-[15px] relative z-[0] overflow-hidden">
      <img class="sm:block hidden absolute right-0 -top-10 md:w-[260px] w-[230px] z-[-1]" src="assets/images/particle-right.png?v=1" alt="">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <p class="text-[#B12130] lg:text-[20px] md:text-[18px] text-[16px] medium mb-3 text-center">
              The Nation Publishers Services
          </p>
          <h2 class="text-[#000] lg:text-[40px] md:text-[35px] text-[30px] leading-[1.1] bold lg:mb-6 mb-3 text-center">
              Enjoy a Variety of Services
          </h2>
          <p class="lg:text-[18px] md:text-[16px] text-[14px] regular max-w-[950px] mx-auto text-center lg:mb-6 mb-3">
              We provide you with a complete suite of writing, editing, proofreading, formatting, design, publishing, and marketing services it for you at an affordable cost, all under one roof. You can trust our professional services.
          </p>
          <div class="vertical-tabs-section mx-auto bg-[#fff]">
              <div class="w-full">
                  <div class="how_work_flight">
                      <div class="vert-tab">
                          <div
                              class="rounded-[6px] recr-content !bg-[#0a081d] active mx-2 relative lg:min-h-[400px]  lg:max-h-[400px] sm:min-h-[250px] sm:max-h-[250px]">
                              <div class="">
                                  <div class="small-content">
                                      <img class="w-[40px] !brightness-200" src="assets/images/service-icon-1.png" alt="">
                                      <h4 class="mb-4 text-[#fff] lg:text-[24px] md:text-[24px] text-[22px] mt-4 text-start bold absolute left-6">
                                          Ghostwriting
                                      </h4>
                                      <p class="text-[#fff] hidden lg:text-[18px] md:text-[16px] text-[14px]">
                                          Do you have a great concept but lack the time to put it into words? The solution is to use The Nation Publisher' ghostwriting services. Reserve your place now and get your book in the timeframe of your choice.
                                      </p>
                                      <a href="javascript:;" class="flex absolute left-4 bottom-4" aria-label="javascript:;">
                                          <div class="flex gap-4 items-center">
                                              <div
                                                  class="bg-[#FFFFFF] rounded-full flex justify-center items-center p-2 h-8 w-8">
                                                  <img src="assets/images/right-arrow.png?v=1" alt="arrow" class="w-6"
                                                      loading="eager" width="57" height="51">
                                              </div>
                                          </div>
                                      </a>
                                  </div>
                                  <div class="work_items_content">
                                      <div class="vert_tab_image_wrrapeer">
                                          <div class="vert-tab-content">
                                              <img class="brightness-50" src="assets/images/service-icon-1.png" alt="">
                                              <h4 class="mt-3 mb-2 text-[#000] lg:text-[26px] md:text-[24px] text-[22px] mt-4 bold">
                                                  Ghostwriting</h4>
                                              <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px]">Do you have a great concept but lack the time to put it into words? The solution is to use The Nation Publisher' ghostwriting services. Reserve your place now and get your book in the timeframe of your choice.
                                              </p>
                                              <div class="absolute left-4 bottom-4">
                                                  <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10  px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                                                      <span class="relative flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                                                          Explore More</span>
                                                      <span class="absolute flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                                                          Explore More</span>
                                                  </a>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <div
                              class="rounded-[6px] recr-content !bg-[#0a081d] mx-2 relative lg:min-h-[400px]  lg:max-h-[400px] sm:min-h-[250px] sm:max-h-[250px]">
                              <div class="small-content">
                                  <img class="w-[40px] !brightness-200 " src="assets/images/service-icon-2.png" alt="">
                                  <h4 class="mb-4 text-[#fff] lg:text-[24px] md:text-[24px] text-[22px] mt-4 text-start bold absolute left-6">
                                      Comprehensive Editing
                                  </h4>
                                  <p class="text-[#fff] hidden lg:text-[18px] md:text-[16px] text-[14px]">
                                      Every best-selling book has a team of dedicated editors working behind the scenes. For a little cost, you may get comprehensive editing services and hire editors from The Nation Publisher.
                                  </p>
                                  <a href="javascript:;" class="flex absolute left-4 bottom-4" aria-label="javascript:;">
                                      <div class="flex gap-4 items-center">
                                          <div
                                              class="bg-[#FFFFFF] rounded-full flex justify-center items-center p-2 h-8 w-8">
                                              <img src="assets/images/right-arrow.png?v=1" alt="arrow" class="w-6"
                                                  loading="eager" width="57" height="51">
                                          </div>
                                      </div>
                                  </a>
                              </div>
                              <div class="work_items_content">
                                  <div class="vert_tab_image_wrrapeer">
                                      <div class="vert-tab-content">
                                          <img class="brightness-50" src="assets/images/service-icon-2.png" alt="">
                                          <h4 class="mt-3 mb-2 text-[#000] lg:text-[26px] md:text-[24px] text-[22px] mt-4 bold">Comprehensive Editing
                                          </h4>
                                          <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px]">
                                              Every best-selling book has a team of dedicated editors working behind the scenes. For a little cost, you may get comprehensive editing services and hire editors from The Nation Publisher.
                                          </p>
                                          <div class="absolute left-4 bottom-4">
                                              <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10  px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                                                  <span class="relative flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                                                      Explore More</span>
                                                  <span class="absolute flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                                                      Explore More</span>
                                              </a>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <div
                              class="rounded-[6px] recr-content !bg-[#0a081d] mx-2 relative lg:min-h-[400px]  lg:max-h-[400px] sm:min-h-[250px] sm:max-h-[250px]">
                              <div class="small-content">
                                  <img class="w-[40px] !brightness-200 " src="assets/images/service-icon-3.png" alt="">
                                  <h4 class="mb-4 text-[#fff] lg:text-[24px] md:text-[24px] text-[22px] mt-4 text-start bold absolute left-6">Publication and Distribution
                                  </h4>
                                  <p class="text-[#fff] hidden lg:text-[18px] md:text-[16px] text-[14px]">Unlike Big Publishing companies, we ensure that you have full control over your work with 100% royalties and we guarantee
                                  </p>
                                  <a href="javascript:;" class="flex absolute left-4 bottom-4" aria-label="javascript:;">
                                      <div class="flex gap-4 items-center">
                                          <div
                                              class="bg-[#FFFFFF] rounded-full flex justify-center items-center p-2 h-8 w-8">
                                              <img src="assets/images/right-arrow.png?v=1" alt="arrow" class="w-6"
                                                  loading="eager" width="57" height="51">
                                          </div>
                                      </div>
                                  </a>
                              </div>
                              <div class="work_items_content">
                                  <div class="vert_tab_image_wrrapeer">
                                      <div class="vert-tab-content">
                                          <img class="brightness-50" src="assets/images/service-icon-3.png" alt="">
                                          <h4 class="mt-3 mb-2 text-[#000] lg:text-[26px] md:text-[24px] text-[22px] mt-4 bold">Publication and Distribution</h4>
                                          <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px]">Unlike Big Publishing companies, we ensure that you have full control over your work with 100% royalties and we guarantee
                                          </p>
                                          <div class="absolute left-4 bottom-4">
                                              <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10  px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                                                  <span class="relative flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                                                      Explore More</span>
                                                  <span class="absolute flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                                                      Explore More</span>
                                              </a>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <div
                              class="rounded-[6px] recr-content !bg-[#0a081d] mx-2 relative lg:min-h-[400px]  lg:max-h-[400px] sm:min-h-[250px] sm:max-h-[250px]">
                              <div class="small-content">
                                  <img class="w-[40px] !brightness-200 " src="assets/images/service-icon-4.png" alt="">
                                  <h4 class="mb-4 text-[#fff] lg:text-[24px] md:text-[24px] text-[22px] mt-4 text-start bold absolute left-6">Typesetting and Design
                                  </h4>
                                  <p class="text-[#fff] hidden lg:text-[18px] md:text-[16px] text-[14px]">Make your work stand out by letting us examine it thoroughly. Our typesetting and design professionals are highly skilled.
                                  </p>
                                  <a href="javascript:;" class="flex absolute left-4 bottom-4" aria-label="javascript:;">
                                      <div class="flex gap-4 items-center">
                                          <div
                                              class="bg-[#FFFFFF] rounded-full flex justify-center items-center p-2 h-8 w-8">
                                              <img src="assets/images/right-arrow.png?v=1" alt="arrow" class="w-6"
                                                  loading="eager" width="57" height="51">
                                          </div>
                                      </div>
                                  </a>
                              </div>
                              <div class="work_items_content">
                                  <div class="vert_tab_image_wrrapeer">
                                      <div class="vert-tab-content">
                                          <img class="brightness-50" src="assets/images/service-icon-4.png" alt="">
                                          <h4 class="mt-3 mb-2 text-[#000] lg:text-[26px] md:text-[24px] text-[22px] mt-4 bold">Typesetting and Design
                                          </h4>
                                          <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px]">Make your work stand out by letting us examine it thoroughly. Our typesetting and design professionals are highly skilled.
                                          </p>
                                          <div class="absolute left-4 bottom-4">
                                              <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10  px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                                                  <span class="relative flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                                                      Explore More</span>
                                                  <span class="absolute flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                                                      Explore More</span>
                                              </a>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <section class="lg:my-[30px] my-[15px]">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center gap-y-4 lg:gap-x-8 gap-x-4">
              <div class="sm:col-span-6 col-span-12 h-full">
                  <div class="cursor-pointer lg:min-h-[400px] lg:max-h-[400px] h-full rounded-[6px] p-[20px] bg-[#f5f5f5] flex flex-col items-start justify-between gap-4 group hover:bg-[#0a081d] transition-all duration-500 ease-in-out">
                      <div class="">
                          <img class="brightness-50 group-hover:brightness-200 transition-all duration-500 ease-in-out" src="assets/images/service-icon-1.png" alt="">
                          <h2 class="mt-3 mb-2 text-[#000] lg:text-[26px] md:text-[24px] text-[22px] mt-4 bold group-hover:text-[#fff] transition-all duration-500 ease-in-out">Premium Book Marketing</h2>
                          <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px] group-hover:text-[#fff]  transition-all duration-500 ease-in-out">
                              The Nation Publisher marketers are professionals who have acquired the skills necessary to ensure that our valued customers receive exactly what they need, on time, and according to mutually agreed-upon deadlines.</p>
                      </div>
                      <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10  px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              Explore More</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              Explore More</span>
                      </a>
                  </div>
              </div>
              <div class="sm:col-span-6 col-span-12 h-full">
                  <div class="cursor-pointer lg:min-h-[400px] lg:max-h-[400px] h-full rounded-[6px] p-[20px] group-hover:bg-[#f5f5f5] transition-all duration-500 ease-in-out bg-[#f5f5f5] flex flex-col items-start justify-between gap-4 group hover:bg-[#0a081d] transition-all duration-300 ease-in-out">
                      <div class="">
                          <img class="brightness-50 group-hover:brightness-200 transition-all duration-500 ease-in-out" src="assets/images/service-icon-2.png" alt="">
                          <h2 class="mt-3 mb-2 text-[#000] lg:text-[26px] md:text-[24px] text-[22px] mt-4 bold group-hover:text-[#fff] transition-all duration-500 ease-in-out">Author Website</h2>
                          <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px] group-hover:text-[#fff] transition-all duration-500 ease-in-out">
                              We have a team of professional writers specializing in writing engaging and premium-quality web content for your author website. You can trust our professional writers to get the job done.</p>
                      </div>
                      <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10  px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              Explore More</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#fff] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              Explore More</span>
                      </a>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <section class="lg:py-[30px] py-[15px] bg-[#020223]">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="sm:col-span-6 col-span-12">
                  <img class="" src="assets/images/Professional-Editing-Services.png" alt="">
              </div>
              <div class="sm:col-span-6 col-span-12">
                  <p class="text-[#B12130] lg:text-[20px] md:text-[18px] text-[16px] medium mb-3">
                      Can’t find the time to write? No problem!
                  </p>
                  <h2 class="text-[#fff] lg:text-[40px] md:text-[35px] text-[30px] leading-[1.1] bold lg:mb-6 mb-3">
                      Our The Nation Publisher Transform Your Ideas into a Reality
                  </h2>
                  <div class="">
                      <p class="text-[#fff] lg:text-[18px] md:text-[16px] text-[14px] regular lg:mb-6 mb-3">
                          We provide top-notch services based on world-class research and a profound understanding of the subject. Let’s get to publishing your book starting today. </p>
                  </div>
                  <div class="flex items-center gap-4 lg:mt-6 mt-4 flex-wrap">
                      <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              Let's get started</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              Let's get started</span>
                      </a>
                      <a href="tel:8046850083" class="block relative bg-transparent border border-[#B12130] rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              (804) 685-0083</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              (804) 685-0083</span>
                      </a>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <section class="lg:py-[30px] py-[15px] relative z-[0] overflow-hidden">
      <img class="sm:block hidden absolute left-0 -top-6 md:w-[260px] w-[230px] z-[-1]" src="assets/images/particle-left.png?v=1" alt="">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="md:col-span-6 col-span-12">
                  <img src="assets/images/Book-Editing-Companies.png" alt="">
              </div>
              <div class="md:col-span-6 col-span-12">
                  <p class="text-[#B12130] lg:text-[20px] md:text-[18px] text-[16px] medium mb-3">
                      Hollywood Ready
                  </p>
                  <h2 class="text-[#000] lg:text-[40px] md:text-[35px] text-[30px] leading-[1.1] bold lg:mb-6 mb-3">
                      From Book to the Big Screen
                  </h2>
                  <div class="relative">
                      <p class="pl-5 before:absolute before:bg-[#000] before:top-0 before:left-0 before:h-full before:w-[2px] text-[#000] lg:text-[18px] md:text-[16px] text-[14px] regular lg:mb-6 mb-3">
                          One of the best things about self-publishing is that you own your book's rights, giving you the freedom to pursue film or TV adaptations on your terms.
                      </p>
                      <p class="pl-5 before:absolute before:bg-[#000] before:top-0 before:left-0 before:h-full before:w-[2px] text-[#000] lg:text-[18px] md:text-[16px] text-[14px] regular lg:mb-6 mb-3">
                          Think your story has screen potential? We can help you polish and refine your book should you choose to pursue that opportunity.</p>
                      <div class="flex flex-wrap items-center gap-x-10 gap-y-4">
                          <div class="flex gap-4 items-center">
                              <img class="pl-5 brightness-50 w-[50px]" src="assets/images/Call.png" alt="">
                              <p class="before:absolute before:bg-[#000] before:top-0 before:left-0 before:h-full before:w-[2px] text-[#000] lg:text-[18px] md:text-[16px] text-[14px] bold">
                                  We Are Opened <span class="block">24 hours</span> </p>
                          </div>
                          <div class="flex gap-4 items-center">
                              <img class="pl-5 brightness-50 w-[80px]" src="assets/images/Delivery.png" alt="">
                              <p class="before:absolute before:bg-[#000] before:top-0 before:left-0 before:h-full before:w-[2px] text-[#000] lg:text-[18px] md:text-[16px] text-[14px] bold">
                                  Manage your Book Online <span class="block">24/7</span> </p>
                          </div>
                      </div>
                  </div>
                  <div class="flex items-center gap-4 lg:mt-6 mt-4 flex-wrap">
                      <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              Let's get started</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              Let's get started</span>
                      </a>
                      <a href="tel:8046850083" class="block relative bg-transparent border border-[#B12130] rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#000] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              (804) 685-0083</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#000] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              (804) 685-0083</span>
                      </a>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <section class="lg:py-[30px] py-[15px] relative z-[0] overflow-hidden">
      <img class="sm:block hidden absolute right-0 -top-10 md:w-[260px] w-[230px] z-[-1]" src="assets/images/particle-right.png?v=1" alt="">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center lg:gap-x-16 gap-y-10">
              <div class="col-span-12 text-center">
                  <h3 class="text-[#000] lg:text-[40px] md:text-[35px] text-[30px] leading-[1.1] bold lg:mb-6 mb-3">
                      Our Unbeatable <span class="">Process</span>
                  </h3>
                  <p class="lg:text-[18px] md:text-[16px] text-[14px] regular max-w-[950px] mx-auto">
                      At The Nation Publishers, we're known for delivering top-notch content writing services.
                      Now, you can dive into the perks of our service too! There are plenty of areas
                      where you can tap into our expertise to get high-quality content. Let's get started!
                  </p>
              </div>
          </div>
          <div class="">
              <img alt="line" src="assets/images/line.webp" class="w-full mt-14 mb-10">
          </div>
      </div>
      <div class="max-w-[950px] mx-auto">
          <div class="md:mb-0 mb-8 md:px-0 px-3">
              <div class="grid grid-cols-12 items-center">
                  <div class="col-span-12 sm:col-span-4">
                      <img alt="process-1" src="assets/images/ghostwriting.webp" class="md:mx-auto md:ml-auto">
                  </div>
                  <div class="col-span-12 sm:col-span-4">
                      <p class="text-[68px] bold sm:text-center relative after:content-[''] after:top-24 after:w-[2px] after:h-[200px] lg:after:bg-[#000]/40 after:absolute after:left-0 after:right-0 after:mx-auto ">01</p>
                  </div>
                  <div class="col-span-12 sm:col-span-4">
                      <p class="text-[24px] bold text-[#000] mb-2 leading-[1.2]">Creative <span
                              class="text-[#B12130]">Writing</span></p>
                      <p class="lg:text-[18px] md:text-[16px] text-[14px] text-[#000] regular">
                          Engage in the art of expression through creative writing. Unleash your thoughts and
                          emotions, creating a world of words that reflects your unique perspective and
                          imagination.
                      </p>
                  </div>
              </div>
          </div>
          <div class="md:mb-0 mb-8 md:px-0 px-3">
              <div class="grid grid-cols-12 items-center">
                  <div class="col-span-12 sm:col-span-4 md:text-right md:order-1 order-3">
                      <p class="text-[24px] bold text-[#000] mb-2 leading-[1.2]">ADHD/ <span
                              class="text-[#B12130]">Executive
                              <span class="md:block">Functions</span></span></p>
                      <p class="lg:text-[18px] md:text-[16px] text-[14px] text-[#000] regular">
                          Navigate the challenges of ADHD and enhance executive functions. Discover effective
                          strategies to manage time, stay organized, and optimize cognitive abilities for improved
                          daily functioning.
                      </p>
                  </div>
                  <div class="col-span-12 sm:col-span-4 md:order-2 order-2">
                      <p class="text-[68px] bold sm:text-center relative after:content-[''] after:top-24 after:w-[2px] after:h-[200px] lg:after:bg-[#000]/40 after:absolute after:left-0 after:right-0 after:mx-auto ">02</p>
                  </div>
                  <div class="col-span-12 sm:col-span-4 md:order-3 order-1">
                      <img alt="process-2" src="assets/images/book-editing.webp" class="md:mx-auto md:ml-auto">
                  </div>
              </div>
          </div>
          <div class="md:mb-0 mb-8 md:px-0 px-3">
              <div class="grid grid-cols-12 items-center">
                  <div class="col-span-12 sm:col-span-4">
                      <img alt="process-3" src="assets/images/book-publishing.webp" class="md:mx-auto md:ml-auto">
                  </div>
                  <div class="col-span-12 sm:col-span-4">
                      <p class="text-[68px] bold sm:text-center relative after:content-[''] after:top-24 after:w-[2px] after:h-[200px] lg:after:bg-[#000]/40 after:absolute after:left-0 after:right-0 after:mx-auto ">03</p>
                  </div>
                  <div class="col-span-12 sm:col-span-4">
                      <p class="text-[24px] bold text-[#000] mb-2 leading-[1.2]">Focusing, <span
                              class="text-[#B12130]"> Meditation,
                              <span class="md:block">Breathwork</span></span></p>
                      <p class="lg:text-[18px] md:text-[16px] text-[14px] text-[#000] regular">
                          Cultivate mindfulness through focusing techniques, meditation, and breathwork. Elevate
                          your awareness, reduce stress, and foster a sense of inner calm to enhance overall
                          well-being.
                      </p>
                  </div>
              </div>
          </div>
          <div class="md:mb-0 mb-8 md:px-0 px-3">
              <div class="grid grid-cols-12 items-center">
                  <div class="col-span-12 sm:col-span-4 md:text-right md:order-1 order-3">
                      <p class="text-[24px] bold text-[#000] mb-2 leading-[1.2]">Creativity and <span>
                              <span class="md:block text-[#B12130]">Meaningful Work</span></span></p>
                      <p class="lg:text-[18px] md:text-[16px] text-[14px] text-[#000] regular">
                          Integrate creativity into your professional life for meaningful work experiences.
                          Uncover innovative solutions, embrace new perspectives, and find fulfillment in the
                          intersection of creativity and productivity.
                      </p>
                  </div>
                  <div class="col-span-12 sm:col-span-4 md:order-2 order-2">
                      <p class="text-[68px] bold sm:text-center relative after:content-[''] after:top-24 after:w-[2px] after:h-[200px] lg:after:bg-[#000]/40 after:absolute after:left-0 after:right-0 after:mx-auto ">04</p>
                  </div>
                  <div class="col-span-12 sm:col-span-4 md:order-3 order-1">
                      <img alt="process-4" src="assets/images/book-marketing.webp" class="md:mx-auto md:ml-auto">
                  </div>
              </div>
          </div>
          <div class="md:mb-0 mb-8 md:px-0 px-3">
              <div class="grid grid-cols-12 items-center">
                  <div class="col-span-12 sm:col-span-4">
                      <img alt="process-5" src="assets/images/turn-your-fiction.webp" class="md:mx-auto md:ml-auto">
                  </div>
                  <div class="col-span-12 sm:col-span-4">
                      <p class="text-[68px] bold sm:text-center">05</p>
                  </div>
                  <div class="col-span-12 sm:col-span-4">
                      <p class="text-[24px] bold text-[#000] mb-2 leading-[1.2]">Spirituality, Psychology,
                          <span>
                              <span class="md:block text-[#B12130]">Effective Communication</span></span>
                      </p>
                      <p class="lg:text-[18px] md:text-[16px] text-[14px] text-[#000] regular">
                          Explore the connection between spirituality and psychology. Enhance your understanding
                          of self and others, fostering effective communication that builds meaningful connections
                          and promotes personal growth.
                      </p>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <section class="lg:py-[30px] py-[15px] bg-[#f5f5f5]">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="md:col-span-6 col-span-12">
                  <p class="text-[#B12130] lg:text-[20px] md:text-[18px] text-[16px] medium mb-3">
                      WHY CHOOSE US
                  </p>
                  <h2 class="text-[#000] lg:text-[40px] md:text-[35px] text-[30px] leading-[1.1] bold lg:mb-6 mb-3">
                      Know Why Our Clients
                      <span class="lg:block">Choose Us Over Others:</span>
                  </h2>
                  <div class="grid grid-cols-12 lg:gap-8 gap-4">
                      <div class="sm:col-span-6 col-span-12">
                          <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px] semi-bold">
                              Your Satisfaction, Our Priority
                          </p>
                          <div class="bg-[#000] h-[2px] w-full my-2"></div>
                          <p class="text-[#000] lg:text-[14px] text-[12px] regular">
                              We believe in quality more than anything and make sure we achieve our client’s satisfaction.
                          </p>
                      </div>
                      <div class="sm:col-span-6 col-span-12">
                          <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px] semi-bold">
                              Experience That Speaks Volumes
                          </p>
                          <div class="bg-[#000] h-[2px] w-full my-2"></div>
                          <p class="text-[#000] lg:text-[14px] text-[12px] regular">
                              We have been in the publishing industry for more than a decade and understand what it takes to publish a book.
                          </p>
                      </div>
                      <div class="sm:col-span-6 col-span-12">
                          <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px] semi-bold">
                              Expert Care for Your Manuscript
                          </p>
                          <div class="bg-[#000] h-[2px] w-full my-2"></div>
                          <p class="text-[#000] lg:text-[14px] text-[12px] regular">
                              Our team of experts give full attention to your book draft to polish it and make it look perfect.
                          </p>
                      </div>
                      <div class="sm:col-span-6 col-span-12">
                          <p class="text-[#000] lg:text-[18px] md:text-[16px] text-[14px] semi-bold">
                              Where Bestsellers Are Born
                          </p>
                          <div class="bg-[#000] h-[2px] w-full my-2"></div>
                          <p class="text-[#000] lg:text-[14px] text-[12px] regular">
                              Bestselling authors and leading entrepreneurs who have earned millions from the books we published for them.
                          </p>
                      </div>
                  </div>
                  <div class="flex items-center gap-4 lg:mt-6 mt-4 flex-wrap">
                      <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              Let's get started</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              Let's get started</span>
                      </a>
                      <a href="tel:8046850083" class="block relative bg-transparent border border-[#B12130] rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#000] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              (804) 685-0083</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#000] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              (804) 685-0083</span>
                      </a>
                  </div>
              </div>
              <div class="md:col-span-6 col-span-12">
                  <img class="md:ml-auto" src="assets/images/Professional-Book-Publisher.png" alt="">
              </div>
          </div>
      </div>
  </section>
  <!--======REVIEWS-SECTION-START======-->
  <?php include('includes/reviews.php') ?>
  <!--======REVIEWS-SECTION-START======-->
  <!--==CONTACTUS-SECTION-START==-->
  <?php include('includes/contact-form.php') ?>
  <!--==CONTACTUS-SECTION-END==-->
  <!--===FAQS-SECTION-START=====-->
  <?php include('includes/faqs.php') ?>
  <!--===FAQS-SECTION-END=====-->
  <?php include('includes/footer.php') ?>
  <?php include('includes/header.php') ?>
  <section class="bg-[#020223] py-4">
      <?php include('includes/navbar.php') ?>
  </section>
  <!--======HERO-SECTION-START======-->
  <section class="bg-[#020223] lg:py-[50px] py-[30px]">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="sm:col-span-6 col-span-12">
                  <h2 class="text-[#FFFFFF] bold xl:text-[55px] lg:text-[45px] md:text-[35px] text-[30px] text-start lg:leading-[1.2] leading-[1.2] lg:mb-4 mb-2 typewriter-heading">Discover our <span class="text-[#b12130]">Publishing Process</span> for Your Next Literary Project</h2>
                  <p class="text-[#FFFFFF] lg:text-[18px] md:text-[16px] text-[14px] lg:pb-4 pb-2 regular">
                      The renowned high-street retailer, Waterstones, is strongly supportive of self-publishing. This means you have the opportunity to visit your local store, introduce yourself, and inquire about the possibility of stocking your book. Regardless of whether a book is self-published or not, it can either be accepted or rejected. If you're curious about the criteria they consider when making these decisions, let's explore further...</p>
                  <p class="text-[#FFFFFF] lg:text-[18px] md:text-[16px] text-[14px] lg:pb-4 pb-2 regular">
                      As a master distributor, we have established strong relationships with major wholesalers, bookstore chains, airports, independent booksellers, and other retail outlets.</p>
                  <a href="javascript:;" onclick="openModal('popup-global')" class="block w-fit relative bg-[#B12130]  rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                      <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                          Start My Book Now</span>
                      <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                          Start My Book Now</span>
                  </a>
              </div>
              <div class="sm:col-span-6 col-span-12">
                  <img class="sm:ml-auto sm:w-auto w-10/12 sm:mx-0 mx-auto" src="assets/images/book-publishing-hero-img.png?v=1" alt="">
              </div>
          </div>
      </div>
  </section>
  <!--======HERO-SECTION-END======-->
  <!--======HERO-SECTION-BOTTOM-IMG-START======-->
  <section>
      <img src="assets/images/banner-bottom-img.png" alt="">
  </section>
  <!--======HERO-SECTION-BOTTOM-IMG-END======-->
  <!--======BRAND-SLIDER-SECTION-START======-->
  <section class="lg:py-[30px] py-[15px] relative z-[0] overflow-hidden">
      <img class=" sm:block hidden absolute left-0 -top-10 md:w-[260px] w-[230px] z-[-1]" src="assets/images/particle-left.png?v=1" alt="">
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
  <!--======BRAND-SLIDER-SECTION-END======-->
  <!--=====FORM-SECTION-START======-->
  <div class="bg-[#FFFFFF] lg:py-[30px] py-[15px]">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="border border-[4px] border-[#b12130] rounded-tl-[30px] rounded-tr-[30px] rounded-br-[30px] rounded-bl-[0px] md:p-[30px] p-[20px]">
              <div class="grid grid-cols-12 items-center gap-4">
                  <div class="sm:col-span-6 col-span-12">
                      <h2 class="text-[#020223] lg:text-[40px] md:text-[35px] text-[30px] text-center leading-[1.1] bold lg:pb-4 pb-2">Start Your Journey</h2>
                      <form action="send.php" method="post">
                          <div class="grid grid-cols-12 items-center gap-2">
                              <div class="col-span-12 mb-2">
                                  <select name="published" class="rounded-full shadow-[0px_2px_2px_#020223] w-full border border-[1px] border-[#000000]/20 py-[13px] px-[20px] text-[#000000] lg:text-[18px] text-[14px] text-[#000] regular bg-[#FFFFFF] focus:outline-none focus:border-none focus:ring-none">
                                      <option class="lg:text-[16px] text-[12px] medium" value="" selected="">Have you published before?</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="YPN">Now</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Y13">1-3 Months</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Y46">4-6 Months</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="YPL">6+ Months</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="NMN">No Manuscript</option>
                                  </select>
                              </div>
                              <div class="col-span-12 mb-2">
                                  <select name="publishedPlans" class="rounded-full shadow-[0px_2px_2px_#020223] w-full border border-[1px] border-[#000000]/20 py-[13px] px-[20px] text-[#000000] lg:text-[18px] text-[14px] text-[#000] regular bg-[#FFFFFF] focus:outline-none focus:border-none focus:ring-none">
                                      <option class="lg:text-[16px] text-[12px] medium" value="" selected="">What type of
                                          book do you plan on publishing?</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Business">Business</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Biography">Biography</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Inspirational">Inspirational</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Non-Fiction">Non-Fiction</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="How-To">How-To</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Autobiography/Memoir">Autobiography/Memoir</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Self-Help">Self-Help</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Children">Children</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Spiritual/Religious">Spiritual/Religious</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Fiction">Fiction</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Art/Photography">Art/Photography</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Cookbook">Cookbook</option>
                                      <option class="lg:text-[16px] text-[12px] medium" value="Other">Other</option>
                                  </select>
                              </div>
                              <div class="col-span-12 mb-2">
                                  <h2 class="text-start text-[#020223] md:text-[23px] text-[20px] medium pb-2 bookerly_display">What services are you looking for?</h2>
                                  <div class="grid grid-cols-12 items-center gap-2">
                                      <div class="md:col-span-4 col-span-6">
                                          <input type="checkbox" class="cursor-pointer accent-[#b12130]" name="services" value="Book Publishing " id="book-publishing">
                                          <label for="book-publishing" class="lg:text-[16px] text-[12px] text-[#000] cursor-pointer ">Book Publishing</label>
                                      </div>
                                      <div class="md:col-span-4 col-span-6">
                                          <input type="checkbox" class="cursor-pointer accent-[#b12130]" name="services" value="Book Publishing " id="book-editing">
                                          <label for="book-editing" class="lg:text-[16px] text-[12px] text-[#000] cursor-pointer ">Book Editing</label>
                                      </div>
                                      <div class="md:col-span-4 col-span-6">
                                          <input type="checkbox" class="cursor-pointer accent-[#b12130]" name="services" value="Book Publishing " id="book-formatting">
                                          <label for="book-formatting" class="lg:text-[16px] text-[12px] text-[#000] cursor-pointer ">Book Formatting</label>
                                      </div>
                                      <div class="md:col-span-4 col-span-6">
                                          <input type="checkbox" class="cursor-pointer accent-[#b12130]" name="services" value="Book Publishing " id="book-proofreading">
                                          <label for="book-proofreading" class="lg:text-[16px] text-[12px] text-[#000] cursor-pointer ">Book Proofreading</label>
                                      </div>
                                      <div class="md:col-span-4 col-span-6">
                                          <input type="checkbox" class="cursor-pointer accent-[#b12130]" name="services" value="Book Publishing " id="book-writing">
                                          <label for="book-writing" class="lg:text-[16px] text-[12px] text-[#000] cursor-pointer ">Book Writing</label>
                                      </div>
                                      <div class="md:col-span-4 col-span-6">
                                          <input type="checkbox" class="cursor-pointer accent-[#b12130]" name="services" value="Book Publishing " id="book-marketing">
                                          <label for="book-marketing" class="lg:text-[16px] text-[12px] text-[#000] cursor-pointer ">Book Marketing</label>
                                      </div>
                                      <div class="md:col-span-4 col-span-6">
                                          <input type="checkbox" class="cursor-pointer accent-[#b12130]" name="services" value="Book Publishing " id="audio-book-publishing">
                                          <label for="audio-book-publishing" class="lg:text-[16px] text-[12px] text-[#000] cursor-pointer ">Audio Book Publishing</label>
                                      </div>
                                      <div class="md:col-span-4 col-span-6">
                                          <input type="checkbox" class="cursor-pointer accent-[#b12130]" name="services" value="Book Publishing " id="book-illustration">
                                          <label for="book-illustration" class="lg:text-[16px] text-[12px] text-[#000] cursor-pointer ">Book illustration</label>
                                      </div>
                                  </div>
                              </div>
                              <div class="sm:col-span-6 col-span-12 mb-2">
                                  <input type="text" name="name" class="rounded-full shadow-[0px_2px_2px_#020223] w-full border border-[1px] border-[#000000]/20 py-[13px] px-[20px] text-[#000000] lg:text-[18px] text-[14px] text-[#000] regular bg-[#FFFFFF] focus:outline-none focus:border-none focus:ring-none" placeholder="Enter Your Full Name" required>
                              </div>
                              <div class="sm:col-span-6 col-span-12 mb-2">
                                  <input type="email" name="email" class="rounded-full shadow-[0px_2px_2px_#020223] w-full border border-[1px] border-[#000000]/20 py-[13px] px-[20px] text-[#000000] lg:text-[18px] text-[14px] text-[#000] regular bg-[#FFFFFF] focus:outline-none focus:border-none focus:ring-none" placeholder="Enter Your Email" required>
                              </div>
                              <div class="col-span-12 mb-2">
                                  <input type="number" name="phone_number" class="rounded-full shadow-[0px_2px_2px_#020223] w-full border border-[1px] border-[#000000]/20 py-[13px] px-[20px] text-[#000000] lg:text-[18px] text-[14px] text-[#000] regular bg-[#FFFFFF] focus:outline-none focus:border-none focus:ring-none" placeholder="Enter Your Phone Number" required>
                              </div>
                              <div class="col-span-12">
                                  <textarea name="message" id="messag"
                                      class="rounded-[10px] shadow-[0px_2px_2px_#020223] w-full border border-[1px] border-[#000000]/20 py-[13px] px-[20px] text-[#000000] lg:text-[18px] text-[14px] text-[#000] regular bg-[#FFFFFF] focus:outline-none focus:border-none focus:ring-none"
                                      placeholder="Type brief description about your book"
                                      required rows="4"></textarea>
                              </div>
                              <div class="col-span-12">
                                  <button type="submit" class=" relative bg-[#B12130]  rounded-[6px] h-10 px-6 w-full flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                                      <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[16px] text-[14px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                                          Submit</span>
                                      <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[16px] text-[14px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                                          Submit</span>
                                  </button>
                              </div>
                          </div>
                      </form>
                  </div>
                  <div class="sm:col-span-6 col-span-12">
                      <img src="assets/images/form-right.png" alt="">
                  </div>
              </div>
          </div>
      </div>
  </div>
  <!--=====FORM-SECTION-END======-->
  <!--======CONTENT-SECTION-START======-->
  <section class="lg:py-[30px] py-[15px] relative z-[0] overflow-hidden">
      <img class="sm:block hidden absolute right-0 -top-10 md:w-[260px] w-[230px] z-[-1]" src="assets/images/particle-right.png?v=1" alt="">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="md:col-span-6 col-span-12 sm:order-1 order-2">
                  <img src="assets/images/Book-Editing-Companies.png" alt="">
              </div>
              <div class="md:col-span-6 col-span-12 sm:order-2 order-1">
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
  <!--======CONTENT-SECTION-END======-->
  <!--======CTA-SECTION-START======-->
  <section class="lg:py-[30px] py-[15px] bg-[#020223]">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="sm:col-span-6 col-span-12 sm:order-1 order-2">
                  <img class="" src="assets/images/Professional-Editing-Services.png" alt="">
              </div>
              <div class="sm:col-span-6 col-span-12 sm:order-2 order-1">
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
  <!--======CTA-SECTION-END======-->
  <!--======PORTFOLIO-SECTION-START======-->
  <?php include('includes/portfolio.php') ?>
  <!--======PORTFOLIO-SECTION-END======-->
  <!--======ABOUT-US-SECTION-START======-->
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
                      <div>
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
  <!--======ABOUT-US-SECTION-END======-->
  <!--======PRICING-SECTION-START======-->
  <div class="hidden lg:py-[30px] py-[15px] bg-[url('assets/images/pricing-bg.svg')] bg-cover bg-no-repeat">
      <div class="max-w-[1280px] mx-auto 2xl:px-0 px-2">
          <p class="text-[#B12130] lg:text-[20px] md:text-[18px] text-[16px] medium mb-3 text-center">
              Packages
          </p>
          <h2 class="text-[#000] lg:text-[40px] md:text-[35px] text-[30px] leading-[1.1] bold lg:mb-6 mb-3 text-center">
              Affordable and Flexible Book Publishing Packages
          </h2>
          <p class="lg:text-[18px] md:text-[16px] text-[14px] regular max-w-[700px] mx-auto text-center lg:mb-6 mb-3">
              offering customers worldwide a diverse range of flexible publishing solutions at budget-friendly prices.
          </p>
          <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
              <div class="md:col-span-4 sm:col-span-6 col-span-12">
                  <div class="bg-[#FFFFFF] rounded-[20px] p-8 shadow-[0px_0px_26px_#0000001a]">
                      <p class="bg-[#b12130] w-fit mx-auto rounded-full px-5 leading-[1.1] py-1.5 text-[#FFFFFF] lg:text-[16px] sm:text-[14px] text-[13px] medium text-center">
                          Simple Start
                      </p>
                      <h2 class="text-[24px] bold text-[#000] my-4 leading-[1.2] text-center">BRONZE PACKAGE</h2>
                      <p class="md:text-[16px] text-[14px] text-[#000] regular text-center max-w-[260px] mx-auto leading-[1.2]">
                          Suitable for newly formed organizations or small incubated startups
                      </p>
                      <ul class="text-start flex flex-col min-h-[180px] max-h-[200px] overflow-y-opacity-0 overflow-y-scroll custom-scrollbar transition-all duration-500 ease-in-out my-4 lg:py-4 py-2">
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Cover Design (e-book and full jacket)
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Proofreading
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">E-Book and Print Formatting (with a maximum of one image)
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Upload to Amazon KDP, Barnes and Nobles and Waterstones
                              </span>
                          </li>
                          <li class="pt-1.5 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[16px] text-[14px] text-[#000000] regular leading-snug">and a dedicated Project Manager
                              </span>
                          </li>
                      </ul>
                      <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              Request A Quote</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              Request A Quote</span>
                      </a>
                  </div>
              </div>
              <div class="md:col-span-4 sm:col-span-6 col-span-12">
                  <div class="bg-[#FFFFFF] rounded-[20px] p-8 shadow-[0px_0px_26px_#0000001a]">
                      <p class="bg-[#b12130] w-fit mx-auto rounded-full px-5 leading-[1.1] py-1.5 text-[#FFFFFF] lg:text-[16px] sm:text-[14px] text-[13px] medium text-center">
                          Essentials
                      </p>
                      <h2 class="text-[24px] bold text-[#000] my-4 leading-[1.2] text-center">SILVER PACKAGE</h2>
                      <p class="md:text-[16px] text-[14px] text-[#000] regular text-center max-w-[260px] mx-auto leading-[1.2]">
                          For medium-sized stable organizations looking to climb up the corporate ladder.
                      </p>
                      <ul class="text-start flex flex-col min-h-[180px] max-h-[200px] overflow-y-opacity-0 overflow-y-scroll custom-scrollbar transition-all duration-500 ease-in-out my-4 lg:py-4 py-2">
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Copyediting
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Cover Design (e-book and full jacket)
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Proofreading
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">E-Book and Print Formatting (with a maximum of one image)
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">5 Author Copies
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">ISBN and BISAC Codes
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Your printed books will be available at Amazon, Waterstones, Overdrive, Gardeners, Apple, Kobo, Scribd, Barnes Noble, Powell’s and thousands of other stores and wholesale bookstore catalogs like Ingram and Baker Taylor, around the world.
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Metadata Creation
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Blurb Edit
                              </span>
                          </li>
                          <li class="pt-1.5 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[16px] text-[14px] text-[#000000] regular leading-snug">and a dedicated Project Manager
                              </span>
                          </li>
                      </ul>
                      <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              Request A Quote</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              Request A Quote</span>
                      </a>
                  </div>
              </div>
              <div class="md:col-span-4 sm:col-span-6 col-span-12 sm:col-start-4">
                  <div class="bg-[#FFFFFF] rounded-[20px] p-8 shadow-[0px_0px_26px_#0000001a]">
                      <p class="bg-[#b12130] w-fit mx-auto rounded-full px-5 leading-[1.1] py-1.5 text-[#FFFFFF] lg:text-[16px] sm:text-[14px] text-[13px] medium text-center">
                          Business Plus
                      </p>
                      <h2 class="text-[24px] bold text-[#000] my-4 leading-[1.2] text-center">GOLD PACKAGE</h2>
                      <p class="md:text-[16px] text-[14px] text-[#000] regular text-center max-w-[260px] mx-auto leading-[1.2]">
                          For pre-established businesses that aim to maintain their presence and claim the crown.
                      </p>
                      <ul class="text-start flex flex-col min-h-[180px] max-h-[200px] overflow-y-opacity-0 overflow-y-scroll custom-scrollbar transition-all duration-500 ease-in-out my-4 lg:py-4 py-2">
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Copyediting
                              </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Cover Design (e-book and full jacket)</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Interior Design and Page Layout Services.</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Proofreading</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">E-Book and Print Formatting (with a maximum of one image)</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">10 Author Copies</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">ISBN and BISAC Codes</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Library of Congress Control Number </span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">U.S. Copyright Registration</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Your book will be available to Amazon, Waterstones, Overdrive, Gardeners, Apple,Kobo, Scribd, Barnes Noble, Powell’s as well as Ingram, Baker Taylor, NACSCORP, Bookazine, Diamond Comic, BPDI, Christian Book Distributors, and 50+ others.</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Amazon "Look Inside" and Google Preview</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Barnes Noble "Read Instantly"</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Image Insertion - B&amp;W*</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">BookStub™ Cards*</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Promotional Materials (bookmarks, postcards, business cards)</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Booksellers Return Program</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Press Release - Web-Optimized Edition</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Bookseller Catalog</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Author Profile Video</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Social Media Coach</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Metadata Creation</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Blurb Edit</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Book Launch Marketing Plan Coaching</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">Marketing Audit (full review of existing website and social media with recommendations)</span>
                          </li>
                          <li class="pb-2 flex gap-x-3 items-start">
                              <img class="w-1.5 h-1.5 mt-1" src="assets/images/dot.png" alt="">
                              <span class="md:text-[14px] text-[12px] text-[#000000] regular leading-snug">and a dedicated Project Manager</span>
                          </li>
                      </ul>
                      <a href="javascript:;" onclick="openModal('popup-global')" class="block relative bg-[#B12130]  rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md">
                          <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                              Request A Quote</span>
                          <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                              Request A Quote</span>
                      </a>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <!--======PRICING-SECTION-END======-->
  <!--======STEPS-SECTION-START======-->
  <section class="lg:py-[30px] py-[15px] relative z-[0] overflow-hidden">
      <img class="sm:block hidden absolute left-0 -top-10 md:w-[260px] w-[230px] z-[-1]" src="assets/images/particle-left.png?v=1" alt="">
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
  <!--======STEPS-SECTION-END======-->
  <!--======WHY-CHOOSE-US-SECTION-START======-->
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
  <!--======WHY-CHOOSE-US-SECTION-END======-->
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
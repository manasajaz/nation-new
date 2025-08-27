  <?php include('includes/header.php') ?>
  <section class="bg-[#0a081d] py-4 bg-[url('assets/images/banner-bg.png')] bg-cover">
      <?php include('includes/navbar.php') ?>
      <!--===HERO-SECTION-START=====-->
      <section class="lg:py-16 py-8">
          <div class="max-w-[1280px] mx-auto lg:px-0 px-2">
              <div class="grid grid-cols-12 items-center lg:gap-8 gap-4">
                  <div class="sm:col-span-8 col-span-12">
                      <h1 class="text-[#FFFFFF] bold xl:text-[90px] lg:text-[70px] md:text-[60px] text-[40px] text-start leading-[1.2] inline-block relative">Website
                          <img class="inline-block xl:w-[400px] lg:w-[300px] sm:w-[200px] w-[120px]" src="assets/images/main-arrow.png" alt="">
                          <img src="assets/images/shade.png" class="absolute xl:top-[-120px] top-[-80px] xl:right-20 right-5 xl:w-[350px] md:w-[250px] w-[200px] sm:block hidden opacity-75" alt="">
                      </h1>
                      <h1 class="text-[#FFFFFF] bold xl:text-[90px] lg:text-[70px] md:text-[60px] text-[40px] text-start leading-[1.2] inline-block">
                          <span class="block">Bringing your</span> ideas to life
                      </h1>
                  </div>
                  <div class="sm:col-span-4 col-span-12 sm:block hidden">
                  </div>
                  <div class="md:col-span-4 sm:col-span-6 col-span-12">
                      <p class="text-[#FFFFFF] lg:text-[14px] text-[12px] lg:pb-4 pb-2 regular">Furious designs is a leading digital design agency, that helps transform your raw ideas and vivify them into meaningful visuals. We provide on- demand holistic design and development services that can help elevate your business swiftly.</p>
                      <img src="assets/images/arrow.png" class="" alt="">
                  </div>
                  <div class="sm:col-span-5 col-span-12 mx-auto w-full">
                      <img src="assets/images/hero-section-img-1.jpg" class="sm:w-auto w-full mx-auto" alt="">
                  </div>
                  <div class="md:col-span-3 col-span-6">
                      <a href="javascript:;" class="start-btn hover:scale-110 block bg-[#B12130] rounded-full md:h-[170px] h-[120px] md:w-[170px] w-[120px] flex items-center flex-col justify-center gap-2">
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
                          <img class="sm:w-[80px] w-[60px]" src="assets/images/clients.webp?v=1" alt="">
                          <h2 class="text-[#FFFFFF] medium leading-[1.2] lg:text-[14px] sm:text-[12px] text-[10px]">100+ Popular <span class="block">Clients</span></h2>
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
                                  <button type="submit" class="cursor-pointer bg-[#B12130] border border-[#B12130] sm:py-3.5 py-1.5 text-[#FFFFFF] medium" aria-label="Submit">Submit</button>
                              </div>
                          </div>
                      </form>
                      <p class="text-[#FFFFFF] light text-[12px] lg:pt-6 pt-4">We're here to help you get digital foot prints.</p>
                  </div>
              </div>
          </div>
      </section>
      <!--===HERO-SECTION-END=====-->
  </section>
  <section class="lg:py-16 py-8">
      <div class="max-w-[1280px] mx-auto lg:px-0 px-2">
          <div class="grid grid-cols-12 items-center gap-4">
              <div class="col-span-12 text-center">
                  <h2
                      class="text-[#000] lg:text-[40px] md:text-[35px] text-[30px] text-center leading-[1.1] bold  lg:mb-6 mb-3">
                      Aspiring authors,
                      <span class="text-[#C21D2E]">
                          we hear you
                      </span>
                  </h2>
                  <p
                      class="text-[#000] lg:text-[16px] text-[14px] regular max-w-[900px] mx-auto">
                      we understand the challenges of breaking into the competitive publishing world. Each
                      year, we are inundated with thousands of manuscripts, and while we can only bring a
                      few selected pieces to life, we recognize the passion and effort that goes into each
                      submission. In an effort to make this journey more personal, proactive, and
                      supportive, we are excited to announce that we now offer authentic one-on-one
                      manuscript support through our dedicated editorial team.
                  </p>
              </div>
              <div class="col-span-12">
                  <form action="send.php" class="lg:w-8/12 md:w-10/12 w-full mx-auto"
                      method="POST">
                      <div class="grid grid-cols-12 gap-4">
                          <div class="col-span-12 md:col-span-6">
                              <input
                                  class="required bg-[#FFFFFF] w-full focus:outline-none xl:placeholder:text-[20px] md:placeholder:text-[18px] placeholder:text-[16px] placeholder:text-[#B9B9C1] lg:h-[55px] h-[45px] lg:px-5 px-3 lg:py-3 py-2 lg:mb-23 2xl:rounded-full rounded-[20px] rounded-[10px] border border-[#020223] lg:text-[16px] text-[14px]"
                                  name="name" placeholder="Enter Your Name" required="" type="text">
                          </div>
                          <div class="col-span-12 md:col-span-6">
                              <input
                                  class="required bg-[#FFFFFF] w-full focus:outline-none xl:placeholder:text-[20px] md:placeholder:text-[18px] placeholder:text-[16px] placeholder:text-[#B9B9C1] lg:h-[55px] h-[45px] lg:px-5 px-3 lg:py-3 py-2 lg:mb-23 2xl:rounded-full rounded-[20px] rounded-[10px] border border-[#020223] lg:text-[16px] text-[14px]"
                                  name="email" placeholder="Enter Your Email" required="" type="email">
                          </div>
                          <div class="col-span-12 md:col-span-6">
                              <input
                                  class="required bg-[#FFFFFF] w-full phone-input focus:outline-none xl:placeholder:text-[20px] md:placeholder:text-[18px] placeholder:text-[16px] placeholder:text-[#B9B9C1] lg:h-[55px] h-[45px] lg:px-5 px-3 lg:py-3 py-2 lg:mb-23 2xl:rounded-full rounded-[20px] rounded-[10px] border border-[#020223] lg:text-[16px] text-[14px]"
                                  name="phone_number" placeholder="Contact Number" required="" type="tel">
                          </div>
                          <div class="col-span-12 md:col-span-6">
                              <input
                                  class="bg-[#FFFFFF] w-full focus:outline-none xl:placeholder:text-[20px] md:placeholder:text-[18px] placeholder:text-[16px] placeholder:text-[#B9B9C1] lg:h-[55px] h-[45px] lg:px-5 px-3 lg:py-3 py-2 lg:mb-23 2xl:rounded-full rounded-[20px] rounded-[10px] border border-[#020223] lg:text-[16px] text-[14px]"
                                  name="word_count" placeholder="Word Count" type="number">
                              <!--<select-->
                              <!--    class="lg:mb-3 cursor-pointer required bg-[#FFFFFF] w-full focus:outline-none xl:placeholder:text-[20px] md:placeholder:text-[18px] placeholder:text-[16px] placeholder:text-[#B9B9C1] lg:h-[55px] h-[45px] lg:px-5 px-3 lg:py-3 py-2 lg:mb-3 2xl:rounded-full rounded-[20px] rounded-[10px] border border-[#020223] xl:text-[22px] lg:text-[16px] text-[14px] valid"-->
                              <!--    name="selectBox" aria-invalid="false">-->
                              <!--    <option value="option1">Word count</option>-->
                              <!--    <option value="option2">Manuscript title</option>-->
                              <!--    <option value="option3">Cover letter</option>-->
                              <!--</select>-->
                          </div>
                          <div class="col-span-12 md:col-span-6">
                              <div class="relative">
                                  <label
                                      class="file-input-label lg:mb-3 cursor-pointer required bg-[#FFFFFF] w-full flex flex-row items-center justify-between focus:outline-none xl:placeholder:text-[20px] md:placeholder:text-[18px] placeholder:text-[16px] placeholder:text-[#B9B9C1] lg:h-[55px] h-[45px] lg:px-5 px-3 lg:py-3 py-2 lg:mb-3 2xl:rounded-full rounded-[20px] rounded-[10px] border border-[#020223] xl:text-[22px] lg:text-[16px] text-[14px] text-[#B9B9C1]"
                                      for="file">
                                      <span>Attach File</span>
                                      <svg class="w-5 h-5" fill="#000000" height="127px" id="Capa_1" stroke="#000000"
                                          stroke-width="0.0095" version="1.1" viewbox="0 0 950 950" width="127px"
                                          xml:space="preserve" xmlns="http://www.w3.org/2000/svg"
                                          xmlns:xlink="http://www.w3.org/1999/xlink">
                                          <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                          <g id="SVGRepo_tracerCarrier" stroke="#CCCCCC" stroke-linecap="round"
                                              stroke-linejoin="round" stroke-width="1.9"></g>
                                          <g id="SVGRepo_iconCarrier">
                                              <g>
                                                  <path
                                                      d="M857.7,141.3c-30.1-30.1-65.1-53.5-104.3-69.4c-37.8-15.3-77.7-23.2-118.7-23.2c-40.9,0-80.9,7.7-118.7,22.9 c-39.1,15.8-74.2,38.9-104.3,68.8L73.1,478.3C49.3,501.9,30.9,529.4,18.3,560.2C6.2,589.9,0,621.3,0,653.6 C0,685.7,6.1,717,18.1,746.7c12.4,30.7,30.7,58.2,54.3,81.899c23.6,23.7,51.2,42,81.9,54.5c29.7,12.101,61.1,18.2,93.3,18.2 c32.2,0,63.6-6.1,93.3-18.1c30.8-12.5,58.399-30.8,82.1-54.4l269.101-268c17.3-17.2,30.6-37.3,39.699-59.7 c8.801-21.6,13.2-44.5,13.2-67.899c0-48.2-18.8-93.2-52.899-127c-34-34.2-79.2-53.1-127.301-53.3c-48.199-0.1-93.5,18.6-127.6,52.7 L269.6,473.3c-8.5,8.5-13.1,19.7-13.1,31.601c0,11.899,4.6,23.199,13.1,31.6l0.7,0.7c17.4,17.5,45.8,17.5,63.3,0.1l168-167.5 c35.1-34.8,92.1-35,127.199-0.399c16.9,16.8,26.101,39.3,26.101,63.399c0,24.3-9.4,47.101-26.5,64.101l-269,268 c-0.5,0.5-0.9,0.899-1.2,1.5c-29.7,28.899-68.9,44.699-110.5,44.5c-41.9-0.2-81.2-16.5-110.6-46c-14.7-15-26.1-32.5-34-52 C95.5,694,91.7,674,91.7,653.6c0-41.8,16.1-80.899,45.4-110.3c0.4-0.3,0.7-0.6,1.1-0.899l337.9-337.8c0.3-0.3,0.6-0.7,0.899-1.1 c21.4-21,46.3-37.4,74-48.5c27-10.8,55.4-16.2,84.601-16.2c29.199,0,57.699,5.6,84.6,16.4c27.9,11.3,52.9,27.8,74.3,49.1 c21.4,21.4,37.9,46.4,49.2,74.3c10.9,26.9,16.4,55.4,16.4,84.6c0,29.3-5.5,57.9-16.5,85c-11.301,28-28,53.2-49.5,74.8l-233.5,232.8 c-8.5,8.5-13.2,19.7-13.2,31.7s4.7,23.2,13.1,31.6l0.5,0.5c17.4,17.4,45.8,17.4,63.2,0L857.5,586.9 C887.601,556.8,911,521.7,926.9,482.6C942.3,444.8,950,404.9,950,363.9c0-40.9-7.8-80.8-23.1-118.5 C911.101,206.3,887.8,171.3,857.7,141.3z">
                                                  </path>
                                              </g>
                                          </g>
                                      </svg>
                                  </label>
                              </div>
                              <input id="file" name="file" style="display: none;" type="file">
                          </div>
                          <div class="col-span-12 md:col-span-6">
                              <select
                                  class="lg:mb-3 cursor-pointer required bg-[#FFFFFF] w-full focus:outline-none xl:placeholder:text-[20px] md:placeholder:text-[18px] placeholder:text-[16px] placeholder:text-[#B9B9C1] lg:h-[55px] h-[45px] lg:px-5 px-3 lg:py-3 py-2 lg:mb-3 2xl:rounded-full rounded-[20px] rounded-[10px] border border-[#020223] xl:text-[22px] lg:text-[16px] text-[14px] text-[#B9B9C1]"
                                  name="selectBox">
                                  <option value="option1">General Genre Category</option>
                                  <option value="option2">Autobiography</option>
                                  <option value="option3">Fiction</option>
                                  <option value="option4">Non fiction</option>
                                  <option value="option5">Memoir</option>
                                  <option value="option5">Self help</option>
                                  <option value="option5">Comic</option>
                                  <option value="option5">Business </option>
                                  <option value="option5">Cook book</option>
                                  <option value="option5">Poetry</option>
                                  <option value="option5">Coffee table book</option>
                                  <option value="option5">Children’s book</option>
                                  <option value="option5">Fantasy</option>
                                  <option value="option5">Sci fi</option>
                              </select>
                          </div>
                          <div class="col-span-12">
                              <textarea
                                  class="lg:mb-3 cursor-pointer required bg-[#FFFFFF] w-full focus:outline-none xl:placeholder:text-[20px] md:placeholder:text-[18px] placeholder:text-[16px] placeholder:text-[#B9B9C1] lg:px-8 px-3 lg:py-3 py-2 lg:mb-3 2xl:rounded-[20px] rounded-[20px] rounded-[10px] border border-[#020223] xl:text-[22px] lg:text-[16px] text-[14px]"
                                  cols="5" id="textarea" name="Picture book, chapter book, plot, age group, etc"
                                  placeholder="Picture book, chapter book, plot, age group, etc" rows="10"></textarea>
                          </div>
                          <div class="col-span-12">
                              <div class="">
                                  <label class="checkbox-container">
                                      <input type="checkbox">
                                  </label>
                                  <label
                                      class="text-[#000] lg:text-[16px] text-[12px] regular  lg:w-[60%] mx-auto leading-[1.2]">
                                      Please check the box to communicate via sms or email (
                                      <a
                                          class="text-[#062B47] font-bold hover:text-[#C21D2E]" href="privacy-policy">
                                          PRIVACY POLICY
                                      </a>
                                      &amp; <a class="text-[#062B47] font-bold hover:text-[#C21D2E]"
                                          href="terms-and-conditions"> TERM &amp;
                                          CONDITIONS </a>) -
                                      Carrier charges may apply for sms. reply stop or unsubscribe to stop to
                                      unsbscribe anytime.
                                  </label>
                              </div>
                          </div>
                      </div>
                      <div class="col-span-12 text-center">
                          <div class="group inline-block lg:mt-5 mt-3 sm:w-auto w-full">
                              <button type="submit" class="w-full mx-auto relative bg-[#B12130] lg:rounded-full rounded-[6px] h-10 lg:px-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md" onclick="openModal('popup-global', this)">
                                  <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                                      SUBMIT</span>
                                  <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                                      SUBMIT</span>
                              </button>
                          </div>
                      </div>
                  </form>
                  <p
                      class="text-[#000] lg:text-[16px] text-[14px] regular lg:w-[60%] mx-auto sm:text-center text-start lg:my-4 my-2">
                      In order to book in your Manuscript Assessment, fill out the form above
                  </p>
                  <p
                      class="text-[#000] lg:text-[16px] text-[14px] regular lg:w-[60%] mx-auto sm:text-center text-start">
                      Attach your manuscript or outline as a Word document to the form above and our editorial team
                      will take the time to review it. Do note we have an influx of manuscripts stacked, hence review
                      time can be anywhere from 4 days to 45 days. One of our editors, will invite you to book in your
                      review time.
                  </p>
              </div>
          </div>
      </div>
  </section>
  <!-- slider -->
  <section class="lg:py-8 py-4 bg-[#f5f5f5]">
      <div class="max-w-[1280px] mx-auto lg:px-0 px-2">
          <div class="grid grid-cols-12">
              <div class="col-span-12">
                  <?php include('includes/slider.php') ?>
              </div>
          </div>
      </div>
  </section>
  <!-- CTA -->
  <section class="lg:py-16 py-8">
      <div class="max-w-[1280px] mx-auto lg:px-0 px-2">
          <div class="grid grid-cols-12 items-center gap-4">
              <div class="col-span-12">
                  <p class="text-[#B12130] lg:text-[36px] md:text-[30px] text-[24px] leading-[1.1] bold mb-3 text-center">
                      We’re so excited to help
                  </p>
                  <h2 class="text-[#000] lg:text-[36px] md:text-[30px] text-[24px] leading-[1.1] bold text-center">
                      you make your stories the best they can be!
                  </h2>
                  <p class="lg:text-[16px] text-[14px] regular max-w-[950px] mx-auto text-center mt-3">
                      For writers who truly wants their story to be the next bestseller, our manuscript assessment ensures that your manuscript not only reaches, but exceeds, its potential. Our full assessment includes an in-depth assessment of your story that includes a two-page summary of feedback along with an editors report on the potential aspects of the book in the market.
                  </p>
              </div>
          </div>
      </div>
  </section>
  <?php include('includes/footer.php') ?>
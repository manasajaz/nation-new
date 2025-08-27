<div id="popup-global" tabindex="-1" class="bg-[#000]/50  fixed top-0 z-[999999] left-0 right-0 z-50 w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal h-full mx-auto flex justify-center items-center hidden">
    
    <div style="position:absolute;left:0;top:0;width:100%;height:100%;z-index:1;" onclick="closeModal('popup-global')"></div>
    <div class="relative z-[2]">
        <div class="relative w-full max-w-[650px] h-auto mx-auto">
            <button type="button" aria-label="button" class="absolute md:top-[10px] md:right-[10px] top-[-10px] right-[-10px] text-[#fff] rounded-full text-sm p-1.5 ml-auto inline-flex items-center z-[999999] max-w-[30px] max-h-[30px] bg-[#B12130]" onclick="closeModal('popup-global')">
                <svg aria-hidden="true" class="w-8 h-8 text-[#fff]" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
            <div class="grid grid-cols-12 items-center rounded-[10px] bg-[#fff] backdrop-blur-lg relative max-w-[450px] border-[3px] border-[#B12130]">

                <div class="col-span-12">
                    <div class="lg:p-8 p-2">

                        <div class="flex flex-col items-start justify-center h-full lg:px-0 md:py-0 py-5 px-3">

                            
                            <h2 class="text-[#000] text-[20px] sm:text-[28px] lg:text-[25px] text-center leading-none uppercase bold max-w-[300px] mx-auto">
                                Lets Discuss About Your Book</h2>
                            <p class="text-[#000] lg:text-[14px] text-[12px] regular pb-4 pt-2 text-center">
                                We believe no one should be charged for merely asking a few questions – this is why our marketing experts are available 5 days of the week to assist you.
                            </p>



                            <form action="send.php" method="post" class="w-full">
                                <div class="grid grid-cols-12 gap-5 gap-y-3">
                                    <div class="col-span-12">
                                        <input type="text" class="required h-[40px] bg-transparent required px-3 lg:placeholder:text-[14px] placeholder:text-[12px] placeholder:text-[#181F21] text-[#181F21] border-[1px] border-[#181F21] focus:outline-none w-full rounded-[8px]" placeholder="Enter Full Name" name="name" required="">
                                    </div>
                                    <div class="col-span-12">
                                        <input type="email" class="required h-[40px] bg-transparent required px-3 lg:placeholder:text-[14px] placeholder:text-[12px] placeholder:text-[#181F21] text-[#181F21] border-[1px] border-[#181F21] focus:outline-none w-full rounded-[8px]" placeholder="Enter Email Address" name="email" required="">
                                    </div>
                                    <div class="col-span-12">
                                        <input type="tel" class="required h-[40px] bg-transparent required px-3 lg:placeholder:text-[14px] placeholder:text-[12px] placeholder:text-[#181F21] text-[#181F21] border-[1px] border-[#181F21] focus:outline-none w-full rounded-[8px]" placeholder="Enter Phone Number" name="phone_number" required="">
                                    </div>
                                    <div class="col-span-12">
                                        <textarea name="message" placeholder="Type Message" cols="20" rows="3" class="pt-3 bg-transparent px-3 lg:placeholder:text-[14px] placeholder:text-[12px] text-[#181F21] placeholder:text-[#181F21] border-[1px] border-[#181F21] focus:outline-none w-full rounded-[8px]"></textarea>
                                    </div>


                                    <div class="col-span-12">

                                       
                                        
                                         <button type="submit" class="w-full relative bg-[#B12130]  rounded-[6px] h-10 px-6 flex items-center gap-2 overflow-hidden transition-all duration-300 ease-in-out group shadow-md" onclick="openModal('popup-global', this)">
                                            <span class="relative flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full transform transition-transform duration-300 ease-in-out group-hover:-translate-y-full capitalize">
                                                Submit</span>
                                            <span class="absolute flex items-center justify-center gap-3 text-[#FFFFFF] sm:text-[14px] text-[12px] medium w-full h-full top-0 left-0 transform translate-y-full transition-transform duration-300 ease-in-out group-hover:translate-y-0 capitalize">
                                                Submit</span>
                                        </button>

                                    </div>

                                   

                                </div>
                            </form>
                        </div>
                    </div>

                </div>

            </div>


        </div>
    </div>
</div>
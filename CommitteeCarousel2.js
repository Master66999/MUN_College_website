const CommitteeCarousel = () => {
    const committeeData = [
        { role: "President", name: "Alex Johnson", bio: "Leading the vision and strategy for MUN 2026 with a passion for international relations." },
        { role: "Vice President", name: "Sarah Chen", bio: "Supporting the executive board and overseeing committee operations." },
        { role: "Secretary", name: "Michael Smith", bio: "Managing communications and maintaining essential records for the event." },
        { role: "Treasurer", name: "Emily Brown", bio: "Handling financial planning, budgeting, and sponsorship allocations." },
        { role: "Event Coordinator", name: "David Wilson", bio: "Organizing logistics and ensuring a seamless experience for all delegates." },
        { role: "Training & Content Head", name: "Jessica Lee", bio: "Curating academic content and training delegates for rigorous debate." },
        { role: "Media Head", name: "Ryan Garcia", bio: "Capturing the event's best moments and managing our digital presence." },
        { role: "Technical Coordinator", name: "Kevin Zhang", bio: "Maintaining the digital infrastructure and technical needs of the MUN." },
        { role: "Patron / Faculty Advisor", name: "Dr. Robert Miller", bio: "Providing guidance and mentorship to the student organizing committee." }
    ];

    const [activeIndex, setActiveIndex] = React.useState(0);
    const [touchStart, setTouchStart] = React.useState(null);
    const [touchEnd, setTouchEnd] = React.useState(null);

    // Minimum swipe distance
    const minSwipeDistance = 50;

    const onTouchStart = (e) => {
        setTouchEnd(null);
        setTouchStart(e.targetTouches[0].clientX);
    };

    const onTouchMove = (e) => {
        setTouchEnd(e.targetTouches[0].clientX);
    };

    const onTouchEnd = () => {
        if (!touchStart || !touchEnd) return;
        const distance = touchStart - touchEnd;
        const isLeftSwipe = distance > minSwipeDistance;
        const isRightSwipe = distance < -minSwipeDistance;
        
        if (isLeftSwipe) {
            nextSlide();
        } else if (isRightSwipe) {
            prevSlide();
        }
    };

    const nextSlide = () => {
        setActiveIndex((prev) => (prev === committeeData.length - 1 ? 0 : prev + 1));
    };

    const prevSlide = () => {
        setActiveIndex((prev) => (prev === 0 ? committeeData.length - 1 : prev - 1));
    };

    const goToSlide = (index) => {
        setActiveIndex(index);
    };

    return (
        <div className="bg-transparent py-20 px-4 overflow-hidden">
            <div className="max-w-6xl mx-auto">
                <div className="text-center mb-16">
                    <h2 className="text-4xl font-bold text-white mb-6" style={{ fontFamily: "'Playfair Display', serif" }}>Organizing Committee</h2>
                    <div className="w-24 h-1 bg-[#D4AF37] mx-auto rounded-full"></div>
                </div>

                <div className="relative flex items-center justify-center h-[500px]">
                    {/* Navigation Arrows */}
                    <button 
                        onClick={prevSlide}
                        className="absolute left-0 md:left-4 z-20 bg-white/80 p-3 rounded-full shadow-md hover:bg-white transition-all text-gray-800 focus:outline-none"
                        aria-label="Previous slide"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <button 
                        onClick={nextSlide}
                        className="absolute right-0 md:right-4 z-20 bg-white/80 p-3 rounded-full shadow-md hover:bg-white transition-all text-gray-800 focus:outline-none"
                        aria-label="Next slide"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    {/* Carousel Container */}
                    <div 
                        className="relative flex items-center justify-center w-full h-full"
                        onTouchStart={onTouchStart}
                        onTouchMove={onTouchMove}
                        onTouchEnd={onTouchEnd}
                    >
                        {committeeData.map((member, index) => {
                            // Calculate position relative to active index
                            let position = index - activeIndex;
                            
                            // Handle wrap around for infinite look
                            if (position > committeeData.length / 2) position -= committeeData.length;
                            if (position < -committeeData.length / 2) position += committeeData.length;

                            // Only show 3-5 cards for performance and visual clarity
                            const isVisible = Math.abs(position) <= 2;
                            if (!isVisible) return null;

                            const isActive = position === 0;
                            const isSide = Math.abs(position) === 1;

                            return (
                                <div
                                    key={index}
                                    className={`absolute transition-all duration-500 ease-out flex flex-col items-center
                                        ${isActive ? 'z-10 opacity-100 scale-100' : 'z-0 opacity-50 scale-75'}
                                        ${isSide ? 'opacity-70 scale-90' : ''}
                                    `}
                                    style={{
                                        transform: `translateX(${position * 110}%) ${isActive ? 'scale(1.1)' : 'scale(0.85)'}`,
                                        filter: isActive ? 'none' : 'blur(1px)'
                                    }}
                                >
                                    <div className={`bg-white/10 backdrop-blur-lg border border-white/20 rounded-[20px] p-8 w-[280px] md:w-[320px] h-[450px] flex flex-col items-center transition-all duration-500 ${isActive ? 'shadow-2xl shadow-yellow-500/20 scale-100' : 'shadow-md scale-90'}`}>
                                        {/* Profile Image Placeholder */}
                                        <div className="w-32 h-32 bg-white/5 rounded-[20px] mb-6 overflow-hidden flex items-center justify-center border border-white/10">
                                            <svg className="w-20 h-20 text-white/30" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                        </div>

                                        {/* Name and Role */}
                                        <h3 className="text-xl font-bold text-white mb-1">{member.name}</h3>
                                        <p className="text-[#D4AF37] font-semibold text-sm uppercase tracking-wider mb-4">{member.role}</p>

                                        {/* Bio */}
                                        <p className="text-gray-300 text-sm leading-relaxed text-center italic">
                                            "{member.bio}"
                                        </p>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </div>

                {/* Dot Indicators */}
                <div className="flex justify-center mt-12 gap-3">
                    {committeeData.map((_, index) => (
                        <button
                            key={index}
                            onClick={() => goToSlide(index)}
                            className={`h-2 rounded-full transition-all duration-300 ${
                                activeIndex === index ? 'bg-[#D4AF37] w-8' : 'bg-gray-300 hover:bg-gray-400 w-2'
                            }`}
                            aria-label={`Go to slide ${index + 1}`}
                        />
                    ))}
                </div>
            </div>
        </div>
    );
};

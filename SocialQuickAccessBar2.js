const SocialQuickAccessBar = () => {
    const socials = [
        { name: 'Instagram', icon: 'fa-instagram', color: '#E1306C', url: '#' },
        { name: 'Facebook', icon: 'fa-facebook-f', color: '#1877F2', url: '#' },
        { name: 'X', icon: 'fa-x-twitter', color: '#000000', url: '#' },
        { name: 'YouTube', icon: 'fa-youtube', color: '#FF0000', url: '#' },
        { name: 'WhatsApp', icon: 'fa-whatsapp', color: '#25D366', url: '#' }
    ];

    return (
        <div className="fixed right-6 top-1/2 -translate-y-1/2 z-[5000]">
            <div className="bg-white/10 backdrop-blur-[15px] border border-[#D4AF37]/30 rounded-full px-3 py-6 flex flex-col items-center gap-6 shadow-[0_0_20px_rgba(212,175,55,0.2)] scale-90 md:scale-100 transition-all duration-300">
                {socials.map((social, index) => (
                    <a
                        key={index}
                        href={social.url}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="group relative flex items-center justify-center w-10 h-10 transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] hover:scale-125"
                        aria-label={social.name}
                    >
                        <i className={`fa-brands ${social.icon} text-white/70 text-xl transition-all duration-300 group-hover:text-[${social.color}] group-hover:drop-shadow-[0_0_8px_${social.color}]`}></i>
                        
                        {/* Brand Glow Style Overlay */}
                        <style dangerouslySetInnerHTML={{ __html: `
                            .group:hover .fa-${social.icon.replace('fa-', '')} {
                                color: ${social.color} !important;
                                filter: drop-shadow(0 0 10px ${social.color});
                                opacity: 1;
                            }
                        `}} />
                    </a>
                ))}
            </div>
        </div>
    );
};

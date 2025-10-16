export function HeroSection() {
  return (
    <div className="relative h-60 bg-gradient-to-r m-2 rounded-lg from-playli-primary to-playli-primary-dark overflow-hidden">
      <img 
        src="https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&h=400" 
        alt="Basketball court arena" 
        className="absolute inset-0 w-full h-full object-cover opacity-60"
      />
      <div className="absolute inset-0 bg-gradient-to-r from-playli-primary/80 to-transparent"></div>
      <div className="relative z-10 p-6 flex items-center h-full">
        <div>
          {/* <div className="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 text-sm font-medium mb-3 inline-block text-white font-poppins">
            03 Jun 2025
          </div> */}
   
          <p className="text-lg text-white/90 font-poppins">Football Match</p>
        </div>
      </div>
    </div>
  );
}

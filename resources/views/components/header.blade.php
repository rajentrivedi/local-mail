<header class="flex items-center gap-4 px-4 py-2 border-b bg-white">
      <!-- <button class="p-2 rounded-full hover:bg-gray-100" aria-label="menu">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="text-slate-700"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button> -->

      <div class="flex items-center gap-3">
        <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-blue-400 text-white font-medium">I</div>
        <h1 class="text-lg font-medium">Mail</h1>
      </div>

      <!-- search -->
      <div class="flex-1 mx-4 p-2 gap-3  px-4 py-2 items-center">
         <form action="{{route('emails.list') }}" method="GET">
            @csrf
            <div class="flex items-center gap-2">
              <input 
                  type="text" 
                  name="email" 
                  id="search" 
                  class="flex-grow p-2 border rounded-lg w-full" 
                  placeholder="example@xyz.com"
              >
              <button 
                  type="submit" 
                  class="bg-blue-500 text-white rounded-lg px-4 py-2 hover:bg-blue-600 whitespace-nowrap"
              >
                  Search
              </button>
          </div>
        </form>
      </div>

      <!-- <div class="flex items-center gap-3">
        <button class="p-2 rounded hover:bg-gray-100">Settings</button>
        <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center">RT</div>
      </div> -->
</header>
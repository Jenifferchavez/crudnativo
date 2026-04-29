<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="./css/login.css">
</head>
<body>

<div class="fixed inset-0 bg-space overflow-hidden flex items-center justify-center">
  <div class="absolute inset-0">
    <div class="absolute top-10 left-20 w-1 h-1 bg-white rounded-full animate-twinkle shadow-[0_0_5px_#fff]"></div>
    <div class="absolute top-40 left-1/2 w-0.5 h-0.5 bg-white rounded-full animate-twinkle-slow"></div>
    <div class="absolute bottom-20 right-1/4 w-1 h-1 bg-white rounded-full animate-twinkle-mid"></div>
    <div class="absolute top-3/4 left-10 w-0.5 h-0.5 bg-white rounded-full animate-twinkle"></div>
    <div class="absolute top-1/4 right-20 w-1 h-1 bg-white rounded-full animate-twinkle-slow"></div>
  </div>

  <div class="absolute inset-0">
    <div class="shooting-star w-[150px]" style="top: 0; right: 0; animation-duration: 4s; animation-delay: 1s;"></div>
    <div class="shooting-star w-[200px]" style="top: 20%; right: -10%; animation-duration: 6s; animation-delay: 3s;"></div>
    <div class="shooting-star w-[120px]" style="top: 40%; right: 10%; animation-duration: 3s; animation-delay: 0s;"></div>
    <div class="shooting-star w-[250px]" style="top: 10%; right: 30%; animation-duration: 5s; animation-delay: 5s;"></div>
  </div>

  <div class="relative z-10 bg-gray-900/60 backdrop-blur-2xl rounded-[2.5rem] shadow-[0_0_50px_-12px_rgba(79,70,229,0.5)] w-full max-w-md p-10 border border-white/10 transition-all duration-500">

    <div class="text-center mb-10">
      <div class="inline-flex items-center justify-center w-16 h-16 rounded-3xl bg-indigo-500/20 border border-indigo-500/30 mb-6 shadow-inner">
        <i class="fa-solid fa-rocket text-indigo-400 text-2xl animate-bounce"></i>
      </div>
      <h2 class="text-4xl font-black text-white tracking-tighter mb-2">GALAXY</h2>
      <p class="text-gray-400 text-sm font-medium tracking-wide uppercase">Hesabınıza Erişin</p>
    </div>

    <form class="space-y-6" id="loginForm">
      <div class="relative group">
        <input type="text" class="w-full px-6 py-4 rounded-2xl bg-white/5 border border-white/10 focus:border-indigo-500/50 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all text-white placeholder-gray-500" placeholder="Username" name="username">
      </div>

      <div class="relative group">
        <input type="password" class="w-full px-6 py-4 rounded-2xl bg-white/5 border border-white/10 focus:border-indigo-500/50 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all text-white placeholder-gray-500" placeholder="Password" name="password">
      </div>

      <button class="w-full py-4 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-2xl shadow-xl shadow-indigo-600/20 transition-all active:scale-95 transform">
        Giriş Yap
      </button>
    </form>

    <div class="relative flex py-8 items-center">
      <div class="flex-grow border-t border-white/5"></div>
      <span class="px-4 text-gray-500 text-[10px] font-bold tracking-[.3em]">SOSYAL</span>
      <div class="flex-grow border-t border-white/5"></div>
    </div>

    <div class="grid grid-cols-2 gap-4">
      <button class="group flex items-center justify-center gap-3 py-3.5 border border-white/10 rounded-2xl bg-white/5 hover:bg-white/10 transition-all active:scale-95">
        <i class="fa-brands fa-google text-white group-hover:text-red-400 transition-colors"></i>
        <span class="text-white text-sm font-semibold">Google</span>
      </button>
      <button class="group flex items-center justify-center gap-3 py-3.5 border border-white/10 rounded-2xl bg-white/5 hover:bg-white/10 transition-all active:scale-95">
        <i class="fa-brands fa-apple text-white text-lg"></i>
        <span class="text-white text-sm font-semibold">Apple</span>
      </button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('loginForm').onsubmit = async (e) => {
        e.preventDefault(); //Evita que el formulario se envíe de forma tradicional

        const formData = new FormData(e.target);

        try{
            //Enviar los datos al controlador mediante FETCH(AJAX).
            const response = await fetch('controllers/AuthController.php?action=login',{
                method: 'POST',
                body: formData
            })

            //Convertir la respuesta a texo primero para poder ver errores de php si ocurren

            const text = await response.text();

            try{
                const data = JSON.parse(text); //Intentar convertir a objeto JSON

                if(data.status === 'success'){
                    window.location.href = 'index.php'; // Si todo esta bien, vamos al dashboard
                }else{
                    Swal.fire({icon:'error', title: 'Error', text:data.message});
                }
            }catch(jsonErr){
                console.error("Respuesta inesperada del servidor: ", text);
                Swal.fire({icon:'warning', title: 'Error Crítico', text:'El servidor no respondió un formato valido'});
            }
        }catch(error){
            Swal.fire({icon:'error', title: 'Fallo de conexión', text:'No se pudo contactar al servidor.'});
        }
    }
</script>
</body>
</html>
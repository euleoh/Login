<div class="container-fluid masthead">
        <div  class="d-flex justify-content-center mt-1" >
            <img class="center rounded-4" src="./img/Logo (1).png" width="100">
        </div>
        <h1 class="text-4xl fw-bold mb-2 text-center text-white">PrimeGym</h1>
        <p class="text-4xl mb-2 text-center text-light">Sua evolução começa aqui</p>
        <div class="d-flex justify-content-center mt-5">
            <div class="card shadow-lg w-50 rounded-3">
                <div class="card-body">
                    @if (session()->has('error'))
                    <div class="alert alert-danger">{{session('error')}}</div>
                    @endif
                    
                    <form class="m-5" wire:submit.prevent='login'>
                        <div class="mb-3">
                            <h3 class="text-center">Fazer Login</h3>
                            <label for="exampleInputEmail1" placeholder="email" class="form-label">
                                <i class="bi bi-envelope"></i> Email</label>
                            
                            <input type="email" class="form-control shadow-lg" id="exampleInputEmail1"
                                aria-describedby="emailHelp" wire:model="email" placeholder="seu@email.com" >
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label"><i class="bi bi-lock">
                                </i> Senha</label>
                            <input type="password" class="form-control shadow-lg" wire:model="password" id="exampleInputPassword1"
                            placeholder="******">
                        </div>
                        <button type="submit" class="btn bg-primary text-white shadow-lg"> Entrar   <i class="bi bi-arrow-right" ></i></button>
                        
                    </form>
                     <a class="link-offset-2 link-underline link-underline-opacity-0 text-dark" 
                        href="file:///C:/Users/Sonia%20vieira/OneDrive/Desktop/PrimeGym/newsenha.html">  Esqueci a senha  </a></p>
                </div>
            </div>
    
    </div>
    </div>
    </div>

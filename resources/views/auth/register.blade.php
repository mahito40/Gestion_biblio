<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
 
      <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>
    <title>Document</title>
    <style>
    :root {
      --cream:    #f5f0e8;
      --parchment:#ede4d0;
      --ink:      #1c1c1e;
      --brown:    #6b4c2a;
      --gold:     #c9a84c;
      --muted:    #7a6f61;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      background-color: var(--cream);
      background-image:
        url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c9a84c' fill-opacity='0.07'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Lato', sans-serif;
    }

    .login-wrapper {
      width: 100%;
      max-width: 440px;
      padding: 1.5rem;
      animation: fadeUp .7s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(28px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .login-card {
      background: #fff;
      border-radius: 6px;
      border: 1px solid var(--parchment);
      box-shadow: 0 2px 6px rgba(0,0,0,.06), 0 12px 40px rgba(0,0,0,.10);
      overflow: hidden;
    }

    .card-banner {
      background: var(--brown);
      background-image: linear-gradient(135deg, #4a2f0f 0%, var(--brown) 60%, #8a6035 100%);
      padding: 2.4rem 2rem 2rem;
      text-align: center;
      position: relative;
    }

    .card-banner::after {
      content: '';
      position: absolute;
      bottom: -1px; left: 0; right: 0;
      height: 24px;
      background: #fff;
      clip-path: ellipse(55% 100% at 50% 100%);
    }

    .banner-icon {
      font-size: 2.6rem;
      color: var(--gold);
      display: block;
      margin-bottom: .5rem;
    }

    .banner-title {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.6rem;
      color: #fff;
      margin: 0;
      letter-spacing: .03em;
    }

    .banner-subtitle {
      font-size: .78rem;
      font-weight: 300;
      color: rgba(255,255,255,.65);
      letter-spacing: .14em;
      text-transform: uppercase;
      margin-top: .25rem;
      margin-bottom: 0;
    }

    .card-body-custom { padding: 2.2rem 2rem 2rem; }

    .form-label {
      font-size: .8rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: .4rem;
    }

    .form-control {
      border: 1.5px solid #ddd6c8;
      border-radius: 4px;
      padding: .65rem 1rem;
      font-size: .95rem;
      color: var(--ink);
      background: var(--cream);
      transition: border-color .2s, box-shadow .2s;
    }

    .form-control:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(201,168,76,.18);
      background: #fff;
      outline: none;
    }

    .input-group-text {
      background: var(--parchment);
      border: 1.5px solid #ddd6c8;
      border-right: none;
      color: var(--muted);
      border-radius: 4px 0 0 4px;
    }

    .input-group .form-control {
      border-left: none;
      border-radius: 0 4px 4px 0;
    }

    .form-check-input:checked {
      background-color: var(--brown);
      border-color: var(--brown);
    }

    .form-check-label { font-size: .88rem; color: var(--muted); }

    .link-gold {
      font-size: .88rem;
      color: var(--gold);
      text-decoration: none;
      transition: color .2s;
    }
    .link-gold:hover { color: var(--brown); text-decoration: underline; }

    .btn-login {
      background: var(--brown);
      background-image: linear-gradient(135deg, #4a2f0f, var(--brown));
      color: #fff;
      border: none;
      border-radius: 4px;
      padding: .75rem;
      font-size: .9rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      transition: opacity .2s, transform .15s;
      width: 100%;
    }

    .btn-login:hover  { opacity: .9; transform: translateY(-1px); color: #fff; }
    .btn-login:active { transform: translateY(0); }

    .divider {
      display: flex;
      align-items: center;
      gap: .75rem;
      color: #ccc;
      font-size: .75rem;
      margin: 1.4rem 0;
    }
    .divider::before, .divider::after {
      content: ''; flex: 1;
      height: 1px; background: #e8e0d4;
    }

    .register-text { text-align: center; font-size: .88rem; color: var(--muted); }

    .login-footer { text-align: center; margin-top: 1.4rem; font-size: .75rem; color: #b0a898; }

    .ornament {
      color: var(--gold);
      font-size: .85rem;
      letter-spacing: .2em;
      display: block;
      text-align: center;
      margin-bottom: 1.4rem;
      opacity: .6;
    }
  </style>
</head>
<body>
    <div class="login-wrapper">
    <div class="login-card">

    <form method="POST" action="{{ route('register') }}" >
         @csrf

        <!-- Email Address -->
      <div class="card-banner">
        <i class="bi bi-book-half banner-icon"></i>
        <h1 class="banner-title">Bibliothèque</h1>
        <p class="banner-subtitle">Espace Membre</p>
      </div>
        <div class="card-body-custom">
         <span class="ornament">✦ &nbsp; ✦ &nbsp; ✦</span>


          <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" class="form-control" id="name" name="name" :value="old('name')" required autofocus
                     placeholder="votre nom" autocomplete="name"/>
                <input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="email" class="form-control" id="email" name="email" :value="old('email')" required autofocus
                     placeholder="votre@email.fr" autocomplete="username"/>
                <input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
          </div>

        <div class="mb-4">
            <label for="password" :value="__('Password')" class="form-label">Mot de passe:</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input id="password" class="form-control"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

               <input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
       </div>
       <div class="mb-4">
            <label for="password" :value="__('Confirm Password')" class="form-label">Confirmer le mot de passe</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input id="password_confirmation" class="form-control"
                            type="password"
                            name="password_confirmation"
                            required autocomplete="new-password" />

               <input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
       </div>
         <!-- Remember Me -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
             @if (Route::has('password.request'))
            <a href="{{ route('login')}}" class="link-gold">Dejà inscrit ?</a>
             @endif
          </div>
              <button type="submit" class="btn btn-login mb-2">
                 <i class="bi bi-box-arrow-in-right me-2"></i>Incrire
              </button>
    </form>
    </div> 
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
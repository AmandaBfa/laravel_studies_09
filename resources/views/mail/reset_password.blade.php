<h3>Laravel - Recuperação de senha</h3>
<p> Caro <strong>{{ $username }}</strong>, para recuperar a senha de usuário, clique no link abaixo</p>
<p><a href="{{ $token_link }}">Recuperar senha</a></p>
<p>Atenciosamente, <br> Equipe de suporte</p>


{{-- <h1>Recuperação de Senha</h1>
<p>Olá,</p>
<p>Você solicitou a redefinição de sua senha. Clique no botão abaixo para redefinir sua senha:</p>
<a href="{{ $token_link }}"
    style="display: inline-block; padding: 10px 20px; color: #fff; background-color: #007bff; text-decoration: none; border-radius: 5px;">Redefinir
    Senha</a>
<p>Se você não solicitou essa alteração, ignore este e-mail.</p>
<p>Atenciosamente,</p>
<p>Equipe {{ config('app.name') }}</p> --}}

<?php
// inc/rodape.php
// A parte de baixo, igual em todas as páginas: rodapé e fecho do <body> e do <html>.
?>
  <!-- ===== RODAPÉ =====
       grid: 1 coluna no telemóvel, 2 a partir de sm (640px), 4 a partir de md (768px) -->
  <footer class="bg-marca-escura text-white text-sm">
    <div class="max-w-5xl mx-auto px-4 py-8 grid gap-6 sm:grid-cols-2 md:grid-cols-4">
      <div>
        <h2 class="font-bold mb-2">AquaGuard</h2>
        <p>Plataforma que liga entidades formadoras, concessionários e nadadores-salvadores.</p>
      </div>
      <nav aria-label="Rodapé">
        <h2 class="font-bold mb-2">Navegação</h2>
        <ul>
          <li><a href="cursos.php" class="hover:underline">Cursos</a></li>
          <li><a href="praias.php" class="hover:underline">Praias</a></li>
          <li><a href="contactos.php" class="hover:underline">Contactos</a></li>
        </ul>
      </nav>
      <div>
        <h2 class="font-bold mb-2">Contactos</h2>
        <a href="contactos.php" class="hover:underline">Fala connosco</a>
        <!-- Link para a administração (pede login) -->
        <a href="admin/entrar.php" class="block mt-2 text-blue-200 hover:underline">Área reservada</a>
      </div>
      <div>
        <h2 class="font-bold mb-2">Redes sociais</h2>
        <p>Facebook · Instagram · YouTube</p>
      </div>
    </div>
    <p class="text-center pb-6 text-blue-200">© AquaGuard · Projeto académico</p>
  </footer>

</body>
</html>

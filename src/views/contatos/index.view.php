<section class="flex">
    <?php require base_path('views/partials/_sidebar.view.php'); ?>

    <main class="w-full mx-auto max-w-1192 py-20">
        <?php require base_path('views/partials/_mensagem.view.php'); ?>
        <div class="flex flex-col h-full max-h-[750px] bg-secondary/40 px-10 rounded-[40px] overflow-y-auto">
            <nav class="w-full flex justify-between items-center p-10 gap-3">
                <div class="text-heading leading-heading text-content-primary font-bold">Lista de contatos</div>

                <div class="flex gap-3">
                    <?php require base_path('views/partials/_buscarContato.view.php'); ?>

                    <?php require base_path('views/partials/_cadastroContato.view.php'); ?>

                    <?php require base_path('views/partials/_visualizarContato.view.php'); ?>
                </div>
            </nav>
            <div class="flex w-full gap-12">
                <div class="w-14 h-full flex flex-col px-5 py-5 gap-3 rounded-3xl bg-brand">
                    <form action="/contatos" class="leading-5 text-center">
                        <?php foreach(range('A', 'Z') as $letra): ?>
                            <button name="searchByLetter" type="submit" value="<?= request()->get('search', $letra); ?>" class="text-medium font-bold opacity-70 text-content-muted no-underline p-0"><?= $letra ?></button>
                        <?php endforeach; ?>
                    </form>
                </div>
                <div class="w-full flex flex-col gap-7">
                    <div class="w-full flex flex-col text-medium leading-medium font-bold text-content-primary gap-5">
                        <input disabled type="text" class="bg-transparent" value="<?= request()->get('searchByLetter'); ?>">
                        <div class="border-b border-b-primary opacity-20"></div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="table">
                            <!-- head -->
                            <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Telefone</th>
                                    <th>Email</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($contatos as $contato) : ?>
                                    <!-- row 1 -->
                                    <tr class="border-b border-b-primary border-opacity-20 p-3">
                                        <?php require base_path('views/partials/_contatos.view.php'); ?>

                                        <th>
                                            <div class="flex justify-end items-center gap-2">
                                                <?php require base_path('views/partials/_editarContato.view.php'); ?>

                                                <?php require base_path('views/partials/_visualizarContatoId.view.php'); ?>

                                                <?php require base_path('views/partials/_DeletarContato.view.php'); ?>
                                            </div>
                                        </th>
                                    </tr>
                                <?php endforeach; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</section>

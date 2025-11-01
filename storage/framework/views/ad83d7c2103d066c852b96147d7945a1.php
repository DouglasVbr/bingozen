

<?php $__env->startSection('title', 'Bem-vindo ao BingoZen'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h1 class="card-title">🎲 Bem-vindo ao BingoZen!</h1>
    </div>
    <div style="text-align: center; padding: 2rem;">
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">
            O jogo de bingo online mais divertido! Ganhe prêmios incríveis e se divirta com outros jogadores.
        </p>
        
        <?php if(auth()->guard()->guest()): ?>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="<?php echo e(route('register')); ?>" class="btn btn-gold">Criar Conta</a>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-primary">Entrar</a>
            </div>
        <?php else: ?>
            <a href="<?php echo e(route('games.index')); ?>" class="btn btn-gold" style="font-size: 1.2rem; padding: 1rem 2rem;">
                Começar a Jogar!
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value"><?php echo e(\App\Models\Game::where('status', 'started')->count()); ?></div>
        <div class="stat-label">Jogos Ativos</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?php echo e(\App\Models\User::count()); ?></div>
        <div class="stat-label">Jogadores</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">R$ <?php echo e(number_format(\App\Models\Game::sum('prize_pool'), 2, ',', '.')); ?></div>
        <div class="stat-label">Prêmios Disponíveis</div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\User\Desktop\bingo\bingozen\resources\views/welcome.blade.php ENDPATH**/ ?>
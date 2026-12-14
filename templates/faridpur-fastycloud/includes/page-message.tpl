{if $pageMessage}
    <div class="alert alert-{$pageMessage.type} alert-dismissible fade show my-3" role="alert" style="border-radius: var(--radius-sm);">
        {$pageMessage.message}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
{/if}

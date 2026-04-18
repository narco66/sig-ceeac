<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkflowNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string  $entityType,   // 'layer' | 'dataset' | 'document'
        public readonly int     $entityId,
        public readonly string  $entityName,
        public readonly string  $fromStatus,
        public readonly string  $toStatus,
        public readonly string  $actorName,
        public readonly ?string $comment = null,
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];

        // Envoyer un e-mail si l'utilisateur a une adresse et que le canal mail est activé
        if (config('sig.notifications.mail_enabled', true) && ! empty($notifiable->email)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->mailSubject();
        $url     = $this->url();

        $mail = (new MailMessage)
            ->subject("[SIG-CEEAC] {$subject}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line($this->buildMessage());

        if ($this->comment) {
            $mail->line("**Commentaire :** {$this->comment}");
        }

        if ($url) {
            $mail->action("Voir la ressource", $url);
        }

        return $mail
            ->line("Plateforme SIG — Commission Économique des États de l'Afrique Centrale")
            ->salutation("L'équipe SIG-CEEAC");
    }

    private function mailSubject(): string
    {
        return match ($this->toStatus) {
            'submitted'    => "Nouvelle soumission : {$this->entityName}",
            'under_review' => "En cours de révision : {$this->entityName}",
            'validated'    => "Validé(e) : {$this->entityName}",
            'rejected'     => "Rejeté(e) : {$this->entityName}",
            'published'    => "Publié(e) : {$this->entityName}",
            'archived'     => "Archivé(e) : {$this->entityName}",
            'draft'        => "Renvoyé(e) en brouillon : {$this->entityName}",
            default        => "Mise à jour du statut : {$this->entityName}",
        };
    }

    public function toArray(object $notifiable): array
    {
        return [
            'entity_type' => $this->entityType,
            'entity_id'   => $this->entityId,
            'entity_name' => $this->entityName,
            'from_status' => $this->fromStatus,
            'to_status'   => $this->toStatus,
            'actor_name'  => $this->actorName,
            'message'     => $this->buildMessage(),
            'icon'        => $this->icon(),
            'color'       => $this->color(),
            'url'         => $this->url(),
            'comment'     => $this->comment,
        ];
    }

    public function buildMessage(): string
    {
        return match ($this->toStatus) {
            'submitted'    => "{$this->actorName} a soumis « {$this->entityName} » pour validation.",
            'under_review' => "{$this->actorName} a démarré la révision de « {$this->entityName} ».",
            'validated'    => "« {$this->entityName} » a été validé(e) par {$this->actorName}.",
            'rejected'     => "« {$this->entityName} » a été rejeté(e) par {$this->actorName}.",
            'published'    => "« {$this->entityName} » a été publié(e) par {$this->actorName}.",
            'archived'     => "« {$this->entityName} » a été archivé(e) par {$this->actorName}.",
            'draft'        => "« {$this->entityName} » a été renvoyé(e) en brouillon par {$this->actorName}.",
            default        => "{$this->actorName} a modifié le statut de « {$this->entityName} ».",
        };
    }

    public function icon(): string
    {
        return match ($this->toStatus) {
            'submitted'    => 'bi-send-fill',
            'under_review' => 'bi-eye-fill',
            'validated'    => 'bi-check-circle-fill',
            'rejected'     => 'bi-x-circle-fill',
            'published'    => 'bi-cloud-check-fill',
            'archived'     => 'bi-archive-fill',
            'draft'        => 'bi-arrow-counterclockwise',
            default        => 'bi-bell-fill',
        };
    }

    public function color(): string
    {
        return match ($this->toStatus) {
            'submitted'    => 'primary',
            'under_review' => 'info',
            'validated'    => 'success',
            'rejected'     => 'danger',
            'published'    => 'success',
            'archived'     => 'secondary',
            'draft'        => 'warning',
            default        => 'secondary',
        };
    }

    public function url(): ?string
    {
        $route = match ($this->entityType) {
            'layer'    => 'layers.show',
            'dataset'  => 'datasets.show',
            'document' => 'documents.show',
            default    => null,
        };

        return $route ? route($route, $this->entityId) : null;
    }
}

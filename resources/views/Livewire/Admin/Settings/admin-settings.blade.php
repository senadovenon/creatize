<div>
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Paramètres de la plateforme</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit.prevent="save">
                <div class="row">

                    <div class="col-lg-6 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations générales</h3>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nom de la plateforme</label>
                                    <input type="text" class="form-control" wire:model.defer="site_name">
                                    @error('site_name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Email administrateur</label>
                                    <input type="email" class="form-control" wire:model.defer="admin_email">
                                    @error('admin_email') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Logo</label>
                                    <input type="file" class="form-control" wire:model="site_logo">
                                    @error('site_logo') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                @if($current_logo)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $current_logo) }}" alt="Logo" style="max-height: 80px;">
                                    </div>
                                @endif

                                <div class="form-group">
                                    <label>Texte de bienvenue</label>
                                    <textarea class="form-control" rows="4" wire:model.defer="welcome_text"></textarea>
                                    @error('welcome_text') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Comptes & inscriptions</h3>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Statut des inscriptions</label>
                                    <select class="form-control" wire:model.defer="registration_status">
                                        <option value="open">Ouvertes</option>
                                        <option value="closed">Fermées</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="approval_required" wire:model.defer="account_approval_required">
                                        <label class="custom-control-label" for="approval_required">
                                            Validation obligatoire des comptes
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="email_notifications" wire:model.defer="email_notifications_enabled">
                                        <label class="custom-control-label" for="email_notifications">
                                            Notifications email activées
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Transactions</h3>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Commission plateforme (%)</label>
                                    <input type="number" step="0.01" class="form-control" wire:model.defer="platform_commission">
                                    @error('platform_commission') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Devise</label>
                                    <input type="text" class="form-control" wire:model.defer="transaction_currency">
                                    @error('transaction_currency') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Montant minimum</label>
                                    <input type="number" step="0.01" class="form-control" wire:model.defer="minimum_transaction_amount">
                                    @error('minimum_transaction_amount') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Contenus</h3>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Taille max image (Ko)</label>
                                    <input type="number" class="form-control" wire:model.defer="max_image_size">
                                    @error('max_image_size') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Formats autorisés</label>
                                    <input type="text" class="form-control" wire:model.defer="allowed_image_formats">
                                    <small class="text-muted">Ex: jpg,jpeg,png,webp</small>
                                    @error('allowed_image_formats') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">SEO de base</h3>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Titre SEO</label>
                                    <input type="text" class="form-control" wire:model.defer="seo_title">
                                    @error('seo_title') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Description SEO</label>
                                    <textarea class="form-control" rows="4" wire:model.defer="seo_description"></textarea>
                                    @error('seo_description') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        Enregistrer les paramètres
                    </button>
                </div>
            </form>

        </div>
    </section>
</div>
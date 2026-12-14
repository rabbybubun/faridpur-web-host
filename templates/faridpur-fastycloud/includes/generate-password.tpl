<form action="#" id="frmGeneratePassword">
    <div class="modal fade" id="modalGeneratePassword" tabindex="-1" role="dialog" aria-labelledby="modalGeneratePasswordTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold" id="modalGeneratePasswordTitle">
                        <i class="fas fa-key mr-2"></i> {lang key='generatePassword.title'}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger w-hidden" id="generatePwLengthError" style="display: none;">
                        {lang key='generatePassword.lengthValidationError'}
                    </div>
                    <div class="form-group row align-items-center">
                        <label for="inputGeneratePasswordLength" class="col-sm-4 col-form-label font-weight-semibold">{lang key='generatePassword.pwLength'}</label>
                        <div class="col-sm-8">
                            <input type="number" min="8" max="64" value="14" step="1" class="form-control input-inline input-inline-100" id="inputGeneratePasswordLength" style="max-width: 110px;">
                        </div>
                    </div>
                    <div class="form-group row align-items-center">
                        <label for="inputGeneratePasswordOutput" class="col-sm-4 col-form-label font-weight-semibold">{lang key='generatePassword.generatedPw'}</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control font-weight-bold" id="inputGeneratePasswordOutput" autocomplete="off" readonly style="font-family: monospace, Courier, sans-serif; font-size: 15px; letter-spacing: 0.5px; background-color: #f8fafc; border: 1.5px solid #cbd5e1;">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-sm-8 offset-sm-4 d-flex gap-2">
                            <button type="submit" class="btn btn-outline-primary btn-sm mr-2" id="btnGeneratePasswordRefresh">
                                <i class="fas fa-sync-alt fa-fw"></i>
                                {lang key='generatePassword.generateNew'}
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm copy-to-clipboard" data-clipboard-target="#inputGeneratePasswordOutput" id="btnCopyGeneratedPassword">
                                <i class="far fa-copy fa-fw"></i>
                                {lang key='copy'}
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        {lang key='close'}
                    </button>
                    <button type="button" class="btn btn-primary" id="btnGeneratePasswordInsert" data-clipboard-target="#inputGeneratePasswordOutput">
                        <i class="fas fa-check fa-fw"></i> {lang key='generatePassword.copyAndInsert'}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

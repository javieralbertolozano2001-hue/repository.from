<!DOCTYPE html>
<html lang="es"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Creados222</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #4f46e5; --secondary-bg: #f8fafc; }
        body { background-color: var(--secondary-bg); font-family: 'Inter', sans-serif; color: #334155; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .card-header { background: white; border-bottom: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 12px 12px 0 0 !important; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #4338ca; border-color: #4338ca; }
        
        /* Modal Estilo Google Forms */
        .modal-content { background-color: #f0f4f8; border: none; border-radius: 16px; }
        .modal-header { background: white; border-bottom: 1px solid #e2e8f0; color: #1e293b; border-radius: 16px 16px 0 0; }
        .modal-footer { background: white; border-top: 1px solid #e2e8f0; border-radius: 0 0 16px 16px; }
        
        .g-card { background: white; border-radius: 12px; padding: 1.5rem; border: 1px solid #e2e8f0; position: relative; overflow: hidden; transition: box-shadow 0.2s; }
        .g-card:focus-within { box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-color: #c7d2fe; }
        .g-card-indicator { position: absolute; left: 0; top: 0; bottom: 0; width: 0; background-color: var(--primary-color); transition: width 0.2s; }
        .g-card:focus-within .g-card-indicator { width: 5px; }
        
        .g-input { width: 100%; background: transparent; border: none; border-bottom: 1px solid #cbd5e1; padding: 0.5rem 0; font-size: 0.95rem; color: #1e293b; outline: none !important; box-shadow: none !important; transition: border-color 0.2s; }
        .g-input:focus { border-bottom: 2px solid var(--primary-color); }
        
        .select2-container--default .select2-selection--single { background: transparent; border: none; border-bottom: 1px solid #cbd5e1; border-radius: 0; height: 38px; outline: none !important; }
        .select2-container--default.select2-container--focus .select2-selection--single { border-bottom: 2px solid var(--primary-color); }
        
        .mic-listening { animation: pulse-red 1.5s infinite; color: #ef4444 !important; }
        @keyframes pulse-red { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.2); opacity: 0.7; } 100% { transform: scale(1); opacity: 1; } }
    </style>
<style>:root{--swal2-outline: 0 0 0 3px rgba(100, 150, 200, 0.5);--swal2-container-padding: 0.625em;--swal2-backdrop: rgba(0, 0, 0, 0.4);--swal2-backdrop-transition: background-color 0.15s;--swal2-width: 32em;--swal2-padding: 0 0 1.25em;--swal2-border: none;--swal2-border-radius: 0.3125rem;--swal2-background: white;--swal2-color: #545454;--swal2-show-animation: swal2-show 0.3s;--swal2-hide-animation: swal2-hide 0.15s forwards;--swal2-icon-zoom: 1;--swal2-icon-animations: true;--swal2-title-padding: 0.8em 1em 0;--swal2-html-container-padding: 1em 1.6em 0.3em;--swal2-input-border: 1px solid #d9d9d9;--swal2-input-border-radius: 0.1875em;--swal2-input-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.06), 0 0 0 3px transparent;--swal2-input-background: transparent;--swal2-input-transition: border-color 0.2s, box-shadow 0.2s;--swal2-input-hover-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.06), 0 0 0 3px transparent;--swal2-input-focus-border: 1px solid #b4dbed;--swal2-input-focus-box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.06), 0 0 0 3px rgba(100, 150, 200, 0.5);--swal2-progress-step-background: #add8e6;--swal2-validation-message-background: #f0f0f0;--swal2-validation-message-color: #666;--swal2-footer-border-color: #eee;--swal2-footer-background: transparent;--swal2-footer-color: inherit;--swal2-timer-progress-bar-background: rgba(0, 0, 0, 0.3);--swal2-close-button-position: initial;--swal2-close-button-inset: auto;--swal2-close-button-font-size: 2.5em;--swal2-close-button-color: #ccc;--swal2-close-button-transition: color 0.2s, box-shadow 0.2s;--swal2-close-button-outline: initial;--swal2-close-button-box-shadow: inset 0 0 0 3px transparent;--swal2-close-button-focus-box-shadow: inset var(--swal2-outline);--swal2-close-button-hover-transform: none;--swal2-actions-justify-content: center;--swal2-actions-width: auto;--swal2-actions-margin: 1.25em auto 0;--swal2-actions-padding: 0;--swal2-actions-border-radius: 0;--swal2-actions-background: transparent;--swal2-action-button-transition: background-color 0.2s, box-shadow 0.2s;--swal2-action-button-hover: black 10%;--swal2-action-button-active: black 10%;--swal2-confirm-button-box-shadow: none;--swal2-confirm-button-border-radius: 0.25em;--swal2-confirm-button-background-color: #7066e0;--swal2-confirm-button-color: #fff;--swal2-deny-button-box-shadow: none;--swal2-deny-button-border-radius: 0.25em;--swal2-deny-button-background-color: #dc3741;--swal2-deny-button-color: #fff;--swal2-cancel-button-box-shadow: none;--swal2-cancel-button-border-radius: 0.25em;--swal2-cancel-button-background-color: #6e7881;--swal2-cancel-button-color: #fff;--swal2-toast-show-animation: swal2-toast-show 0.5s;--swal2-toast-hide-animation: swal2-toast-hide 0.1s forwards;--swal2-toast-border: none;--swal2-toast-box-shadow: 0 0 1px hsl(0deg 0% 0% / 0.075), 0 1px 2px hsl(0deg 0% 0% / 0.075), 1px 2px 4px hsl(0deg 0% 0% / 0.075), 1px 3px 8px hsl(0deg 0% 0% / 0.075), 2px 4px 16px hsl(0deg 0% 0% / 0.075)}[data-swal2-theme=dark]{--swal2-dark-theme-black: #19191a;--swal2-dark-theme-white: #e1e1e1;--swal2-background: var(--swal2-dark-theme-black);--swal2-color: var(--swal2-dark-theme-white);--swal2-footer-border-color: #555;--swal2-input-background: color-mix(in srgb, var(--swal2-dark-theme-black), var(--swal2-dark-theme-white) 10%);--swal2-validation-message-background: color-mix( in srgb, var(--swal2-dark-theme-black), var(--swal2-dark-theme-white) 10% );--swal2-validation-message-color: var(--swal2-dark-theme-white);--swal2-timer-progress-bar-background: rgba(255, 255, 255, 0.7)}@media(prefers-color-scheme: dark){[data-swal2-theme=auto]{--swal2-dark-theme-black: #19191a;--swal2-dark-theme-white: #e1e1e1;--swal2-background: var(--swal2-dark-theme-black);--swal2-color: var(--swal2-dark-theme-white);--swal2-footer-border-color: #555;--swal2-input-background: color-mix(in srgb, var(--swal2-dark-theme-black), var(--swal2-dark-theme-white) 10%);--swal2-validation-message-background: color-mix( in srgb, var(--swal2-dark-theme-black), var(--swal2-dark-theme-white) 10% );--swal2-validation-message-color: var(--swal2-dark-theme-white);--swal2-timer-progress-bar-background: rgba(255, 255, 255, 0.7)}}body.swal2-shown:not(.swal2-no-backdrop,.swal2-toast-shown){overflow:hidden}body.swal2-height-auto{height:auto !important}body.swal2-no-backdrop .swal2-container{background-color:rgba(0,0,0,0) !important;pointer-events:none}body.swal2-no-backdrop .swal2-container .swal2-popup{pointer-events:auto}body.swal2-no-backdrop .swal2-container .swal2-modal{box-shadow:0 0 10px var(--swal2-backdrop)}body.swal2-toast-shown .swal2-container{box-sizing:border-box;width:360px;max-width:100%;background-color:rgba(0,0,0,0);pointer-events:none}body.swal2-toast-shown .swal2-container.swal2-top{inset:0 auto auto 50%;transform:translateX(-50%)}body.swal2-toast-shown .swal2-container.swal2-top-end,body.swal2-toast-shown .swal2-container.swal2-top-right{inset:0 0 auto auto}body.swal2-toast-shown .swal2-container.swal2-top-start,body.swal2-toast-shown .swal2-container.swal2-top-left{inset:0 auto auto 0}body.swal2-toast-shown .swal2-container.swal2-center-start,body.swal2-toast-shown .swal2-container.swal2-center-left{inset:50% auto auto 0;transform:translateY(-50%)}body.swal2-toast-shown .swal2-container.swal2-center{inset:50% auto auto 50%;transform:translate(-50%, -50%)}body.swal2-toast-shown .swal2-container.swal2-center-end,body.swal2-toast-shown .swal2-container.swal2-center-right{inset:50% 0 auto auto;transform:translateY(-50%)}body.swal2-toast-shown .swal2-container.swal2-bottom-start,body.swal2-toast-shown .swal2-container.swal2-bottom-left{inset:auto auto 0 0}body.swal2-toast-shown .swal2-container.swal2-bottom{inset:auto auto 0 50%;transform:translateX(-50%)}body.swal2-toast-shown .swal2-container.swal2-bottom-end,body.swal2-toast-shown .swal2-container.swal2-bottom-right{inset:auto 0 0 auto}@media print{body.swal2-shown:not(.swal2-no-backdrop,.swal2-toast-shown){overflow-y:scroll !important}body.swal2-shown:not(.swal2-no-backdrop,.swal2-toast-shown)>[aria-hidden=true]{display:none}body.swal2-shown:not(.swal2-no-backdrop,.swal2-toast-shown) .swal2-container{position:static !important}}div:where(.swal2-container){display:grid;position:fixed;z-index:1060;inset:0;box-sizing:border-box;grid-template-areas:"top-start     top            top-end" "center-start  center         center-end" "bottom-start  bottom-center  bottom-end";grid-template-rows:minmax(min-content, auto) minmax(min-content, auto) minmax(min-content, auto);height:100%;padding:var(--swal2-container-padding);overflow-x:hidden;transition:var(--swal2-backdrop-transition);-webkit-overflow-scrolling:touch}div:where(.swal2-container).swal2-backdrop-show,div:where(.swal2-container).swal2-noanimation{background:var(--swal2-backdrop)}div:where(.swal2-container).swal2-backdrop-hide{background:rgba(0,0,0,0) !important}div:where(.swal2-container).swal2-top-start,div:where(.swal2-container).swal2-center-start,div:where(.swal2-container).swal2-bottom-start{grid-template-columns:minmax(0, 1fr) auto auto}div:where(.swal2-container).swal2-top,div:where(.swal2-container).swal2-center,div:where(.swal2-container).swal2-bottom{grid-template-columns:auto minmax(0, 1fr) auto}div:where(.swal2-container).swal2-top-end,div:where(.swal2-container).swal2-center-end,div:where(.swal2-container).swal2-bottom-end{grid-template-columns:auto auto minmax(0, 1fr)}div:where(.swal2-container).swal2-top-start>.swal2-popup{align-self:start}div:where(.swal2-container).swal2-top>.swal2-popup{grid-column:2;place-self:start center}div:where(.swal2-container).swal2-top-end>.swal2-popup,div:where(.swal2-container).swal2-top-right>.swal2-popup{grid-column:3;place-self:start end}div:where(.swal2-container).swal2-center-start>.swal2-popup,div:where(.swal2-container).swal2-center-left>.swal2-popup{grid-row:2;align-self:center}div:where(.swal2-container).swal2-center>.swal2-popup{grid-column:2;grid-row:2;place-self:center center}div:where(.swal2-container).swal2-center-end>.swal2-popup,div:where(.swal2-container).swal2-center-right>.swal2-popup{grid-column:3;grid-row:2;place-self:center end}div:where(.swal2-container).swal2-bottom-start>.swal2-popup,div:where(.swal2-container).swal2-bottom-left>.swal2-popup{grid-column:1;grid-row:3;align-self:end}div:where(.swal2-container).swal2-bottom>.swal2-popup{grid-column:2;grid-row:3;place-self:end center}div:where(.swal2-container).swal2-bottom-end>.swal2-popup,div:where(.swal2-container).swal2-bottom-right>.swal2-popup{grid-column:3;grid-row:3;place-self:end end}div:where(.swal2-container).swal2-grow-row>.swal2-popup,div:where(.swal2-container).swal2-grow-fullscreen>.swal2-popup{grid-column:1/4;width:100%}div:where(.swal2-container).swal2-grow-column>.swal2-popup,div:where(.swal2-container).swal2-grow-fullscreen>.swal2-popup{grid-row:1/4;align-self:stretch}div:where(.swal2-container).swal2-no-transition{transition:none !important}div:where(.swal2-container)[popover]{width:auto;border:0}div:where(.swal2-container) div:where(.swal2-popup){display:none;position:relative;box-sizing:border-box;grid-template-columns:minmax(0, 100%);width:var(--swal2-width);max-width:100%;padding:var(--swal2-padding);border:var(--swal2-border);border-radius:var(--swal2-border-radius);background:var(--swal2-background);color:var(--swal2-color);font-family:inherit;font-size:1rem;container-name:swal2-popup}div:where(.swal2-container) div:where(.swal2-popup):focus{outline:none}div:where(.swal2-container) div:where(.swal2-popup).swal2-loading{overflow-y:hidden}div:where(.swal2-container) div:where(.swal2-popup).swal2-draggable{cursor:grab}div:where(.swal2-container) div:where(.swal2-popup).swal2-draggable div:where(.swal2-icon){cursor:grab}div:where(.swal2-container) div:where(.swal2-popup).swal2-dragging{cursor:grabbing}div:where(.swal2-container) div:where(.swal2-popup).swal2-dragging div:where(.swal2-icon){cursor:grabbing}div:where(.swal2-container) h2:where(.swal2-title){position:relative;max-width:100%;margin:0;padding:var(--swal2-title-padding);color:inherit;font-size:1.875em;font-weight:600;text-align:center;text-transform:none;overflow-wrap:break-word;cursor:initial}div:where(.swal2-container) div:where(.swal2-actions){display:flex;z-index:1;box-sizing:border-box;flex-wrap:wrap;align-items:center;justify-content:var(--swal2-actions-justify-content);width:var(--swal2-actions-width);margin:var(--swal2-actions-margin);padding:var(--swal2-actions-padding);border-radius:var(--swal2-actions-border-radius);background:var(--swal2-actions-background)}div:where(.swal2-container) div:where(.swal2-loader){display:none;align-items:center;justify-content:center;width:2.2em;height:2.2em;margin:0 1.875em;animation:swal2-rotate-loading 1.5s linear 0s infinite normal;border-width:.25em;border-style:solid;border-radius:100%;border-color:#2778c4 rgba(0,0,0,0) #2778c4 rgba(0,0,0,0)}div:where(.swal2-container) button:where(.swal2-styled){margin:.3125em;padding:.625em 1.1em;transition:var(--swal2-action-button-transition);border:none;box-shadow:0 0 0 3px rgba(0,0,0,0);font-weight:500}div:where(.swal2-container) button:where(.swal2-styled):not([disabled]){cursor:pointer}div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-confirm){border-radius:var(--swal2-confirm-button-border-radius);background:initial;background-color:var(--swal2-confirm-button-background-color);box-shadow:var(--swal2-confirm-button-box-shadow);color:var(--swal2-confirm-button-color);font-size:1em}div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-confirm):hover{background-color:color-mix(in srgb, var(--swal2-confirm-button-background-color), var(--swal2-action-button-hover))}div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-confirm):active{background-color:color-mix(in srgb, var(--swal2-confirm-button-background-color), var(--swal2-action-button-active))}div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-deny){border-radius:var(--swal2-deny-button-border-radius);background:initial;background-color:var(--swal2-deny-button-background-color);box-shadow:var(--swal2-deny-button-box-shadow);color:var(--swal2-deny-button-color);font-size:1em}div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-deny):hover{background-color:color-mix(in srgb, var(--swal2-deny-button-background-color), var(--swal2-action-button-hover))}div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-deny):active{background-color:color-mix(in srgb, var(--swal2-deny-button-background-color), var(--swal2-action-button-active))}div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-cancel){border-radius:var(--swal2-cancel-button-border-radius);background:initial;background-color:var(--swal2-cancel-button-background-color);box-shadow:var(--swal2-cancel-button-box-shadow);color:var(--swal2-cancel-button-color);font-size:1em}div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-cancel):hover{background-color:color-mix(in srgb, var(--swal2-cancel-button-background-color), var(--swal2-action-button-hover))}div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-cancel):active{background-color:color-mix(in srgb, var(--swal2-cancel-button-background-color), var(--swal2-action-button-active))}div:where(.swal2-container) button:where(.swal2-styled):focus-visible{outline:none;box-shadow:var(--swal2-action-button-focus-box-shadow)}div:where(.swal2-container) button:where(.swal2-styled)[disabled]:not(.swal2-loading){opacity:.4}div:where(.swal2-container) button:where(.swal2-styled)::-moz-focus-inner{border:0}div:where(.swal2-container) div:where(.swal2-footer){margin:1em 0 0;padding:1em 1em 0;border-top:1px solid var(--swal2-footer-border-color);background:var(--swal2-footer-background);color:var(--swal2-footer-color);font-size:1em;text-align:center;cursor:initial}div:where(.swal2-container) .swal2-timer-progress-bar-container{position:absolute;right:0;bottom:0;left:0;grid-column:auto !important;overflow:hidden;border-bottom-right-radius:var(--swal2-border-radius);border-bottom-left-radius:var(--swal2-border-radius)}div:where(.swal2-container) div:where(.swal2-timer-progress-bar){width:100%;height:.25em;background:var(--swal2-timer-progress-bar-background)}div:where(.swal2-container) img:where(.swal2-image){max-width:100%;margin:2em auto 1em;cursor:initial}div:where(.swal2-container) button:where(.swal2-close){position:var(--swal2-close-button-position);inset:var(--swal2-close-button-inset);z-index:2;align-items:center;justify-content:center;width:1.2em;height:1.2em;margin-top:0;margin-right:0;margin-bottom:-1.2em;padding:0;overflow:hidden;transition:var(--swal2-close-button-transition);border:none;border-radius:var(--swal2-border-radius);outline:var(--swal2-close-button-outline);background:rgba(0,0,0,0);color:var(--swal2-close-button-color);font-family:monospace;font-size:var(--swal2-close-button-font-size);cursor:pointer;justify-self:end}div:where(.swal2-container) button:where(.swal2-close):hover{transform:var(--swal2-close-button-hover-transform);background:rgba(0,0,0,0);color:#f27474}div:where(.swal2-container) button:where(.swal2-close):focus-visible{outline:none;box-shadow:var(--swal2-close-button-focus-box-shadow)}div:where(.swal2-container) button:where(.swal2-close)::-moz-focus-inner{border:0}div:where(.swal2-container) div:where(.swal2-html-container){z-index:1;justify-content:center;margin:0;padding:var(--swal2-html-container-padding);overflow:auto;color:inherit;font-size:1.125em;font-weight:normal;line-height:normal;text-align:center;overflow-wrap:break-word;word-break:break-word;cursor:initial}div:where(.swal2-container) input:where(.swal2-input),div:where(.swal2-container) input:where(.swal2-file),div:where(.swal2-container) textarea:where(.swal2-textarea),div:where(.swal2-container) select:where(.swal2-select),div:where(.swal2-container) div:where(.swal2-radio),div:where(.swal2-container) label:where(.swal2-checkbox){margin:1em 2em 3px}div:where(.swal2-container) input:where(.swal2-input),div:where(.swal2-container) input:where(.swal2-file),div:where(.swal2-container) textarea:where(.swal2-textarea){box-sizing:border-box;width:auto;transition:var(--swal2-input-transition);border:var(--swal2-input-border);border-radius:var(--swal2-input-border-radius);background:var(--swal2-input-background);box-shadow:var(--swal2-input-box-shadow);color:inherit;font-size:1.125em}div:where(.swal2-container) input:where(.swal2-input).swal2-inputerror,div:where(.swal2-container) input:where(.swal2-file).swal2-inputerror,div:where(.swal2-container) textarea:where(.swal2-textarea).swal2-inputerror{border-color:#f27474 !important;box-shadow:0 0 2px #f27474 !important}div:where(.swal2-container) input:where(.swal2-input):hover,div:where(.swal2-container) input:where(.swal2-file):hover,div:where(.swal2-container) textarea:where(.swal2-textarea):hover{box-shadow:var(--swal2-input-hover-box-shadow)}div:where(.swal2-container) input:where(.swal2-input):focus,div:where(.swal2-container) input:where(.swal2-file):focus,div:where(.swal2-container) textarea:where(.swal2-textarea):focus{border:var(--swal2-input-focus-border);outline:none;box-shadow:var(--swal2-input-focus-box-shadow)}div:where(.swal2-container) input:where(.swal2-input)::placeholder,div:where(.swal2-container) input:where(.swal2-file)::placeholder,div:where(.swal2-container) textarea:where(.swal2-textarea)::placeholder{color:#ccc}div:where(.swal2-container) .swal2-range{margin:1em 2em 3px;background:var(--swal2-background)}div:where(.swal2-container) .swal2-range input{width:80%}div:where(.swal2-container) .swal2-range output{width:20%;color:inherit;font-weight:600;text-align:center}div:where(.swal2-container) .swal2-range input,div:where(.swal2-container) .swal2-range output{height:2.625em;padding:0;font-size:1.125em;line-height:2.625em}div:where(.swal2-container) .swal2-input{height:2.625em;padding:0 .75em}div:where(.swal2-container) .swal2-file{width:75%;margin-right:auto;margin-left:auto;background:var(--swal2-input-background);font-size:1.125em}div:where(.swal2-container) .swal2-textarea{height:6.75em;padding:.75em}div:where(.swal2-container) .swal2-select{min-width:50%;max-width:100%;padding:.375em .625em;background:var(--swal2-input-background);color:inherit;font-size:1.125em}div:where(.swal2-container) .swal2-radio,div:where(.swal2-container) .swal2-checkbox{align-items:center;justify-content:center;background:var(--swal2-background);color:inherit}div:where(.swal2-container) .swal2-radio label,div:where(.swal2-container) .swal2-checkbox label{margin:0 .6em;font-size:1.125em}div:where(.swal2-container) .swal2-radio input,div:where(.swal2-container) .swal2-checkbox input{flex-shrink:0;margin:0 .4em}div:where(.swal2-container) label:where(.swal2-input-label){display:flex;justify-content:center;margin:1em auto 0}div:where(.swal2-container) div:where(.swal2-validation-message){align-items:center;justify-content:center;margin:1em 0 0;padding:.625em;overflow:hidden;background:var(--swal2-validation-message-background);color:var(--swal2-validation-message-color);font-size:1em;font-weight:300}div:where(.swal2-container) div:where(.swal2-validation-message)::before{content:"!";display:inline-block;width:1.5em;min-width:1.5em;height:1.5em;margin:0 .625em;border-radius:50%;background-color:#f27474;color:#fff;font-weight:600;line-height:1.5em;text-align:center}div:where(.swal2-container) .swal2-progress-steps{flex-wrap:wrap;align-items:center;max-width:100%;margin:1.25em auto;padding:0;background:rgba(0,0,0,0);font-weight:600}div:where(.swal2-container) .swal2-progress-steps li{display:inline-block;position:relative}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step{z-index:20;flex-shrink:0;width:2em;height:2em;border-radius:2em;background:#2778c4;color:#fff;line-height:2em;text-align:center}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step.swal2-active-progress-step{background:#2778c4}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step.swal2-active-progress-step~.swal2-progress-step{background:var(--swal2-progress-step-background);color:#fff}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step.swal2-active-progress-step~.swal2-progress-step-line{background:var(--swal2-progress-step-background)}div:where(.swal2-container) .swal2-progress-steps .swal2-progress-step-line{z-index:10;flex-shrink:0;width:2.5em;height:.4em;margin:0 -1px;background:#2778c4}div:where(.swal2-icon){position:relative;box-sizing:content-box;justify-content:center;width:5em;height:5em;margin:2.5em auto .6em;zoom:var(--swal2-icon-zoom);border:.25em solid rgba(0,0,0,0);border-radius:50%;border-color:#000;font-family:inherit;line-height:5em;cursor:default;user-select:none}div:where(.swal2-icon) .swal2-icon-content{display:flex;align-items:center;font-size:3.75em}div:where(.swal2-icon).swal2-error{border-color:#f27474;color:#f27474}div:where(.swal2-icon).swal2-error .swal2-x-mark{position:relative;flex-grow:1}div:where(.swal2-icon).swal2-error [class^=swal2-x-mark-line]{display:block;position:absolute;top:2.3125em;width:2.9375em;height:.3125em;border-radius:.125em;background-color:#f27474}div:where(.swal2-icon).swal2-error [class^=swal2-x-mark-line][class$=left]{left:1.0625em;transform:rotate(45deg)}div:where(.swal2-icon).swal2-error [class^=swal2-x-mark-line][class$=right]{right:1em;transform:rotate(-45deg)}@container swal2-popup style(--swal2-icon-animations:true){div:where(.swal2-icon).swal2-error.swal2-icon-show{animation:swal2-animate-error-icon .5s}div:where(.swal2-icon).swal2-error.swal2-icon-show .swal2-x-mark{animation:swal2-animate-error-x-mark .5s}}div:where(.swal2-icon).swal2-warning{border-color:#f8bb86;color:#f8bb86}@container swal2-popup style(--swal2-icon-animations:true){div:where(.swal2-icon).swal2-warning.swal2-icon-show{animation:swal2-animate-error-icon .5s}div:where(.swal2-icon).swal2-warning.swal2-icon-show .swal2-icon-content{animation:swal2-animate-i-mark .5s}}div:where(.swal2-icon).swal2-info{border-color:#3fc3ee;color:#3fc3ee}@container swal2-popup style(--swal2-icon-animations:true){div:where(.swal2-icon).swal2-info.swal2-icon-show{animation:swal2-animate-error-icon .5s}div:where(.swal2-icon).swal2-info.swal2-icon-show .swal2-icon-content{animation:swal2-animate-i-mark .8s}}div:where(.swal2-icon).swal2-question{border-color:#87adbd;color:#87adbd}@container swal2-popup style(--swal2-icon-animations:true){div:where(.swal2-icon).swal2-question.swal2-icon-show{animation:swal2-animate-error-icon .5s}div:where(.swal2-icon).swal2-question.swal2-icon-show .swal2-icon-content{animation:swal2-animate-question-mark .8s}}div:where(.swal2-icon).swal2-success{border-color:#a5dc86;color:#a5dc86}div:where(.swal2-icon).swal2-success [class^=swal2-success-circular-line]{position:absolute;width:3.75em;height:7.5em;border-radius:50%}div:where(.swal2-icon).swal2-success [class^=swal2-success-circular-line][class$=left]{top:-0.4375em;left:-2.0635em;transform:rotate(-45deg);transform-origin:3.75em 3.75em;border-radius:7.5em 0 0 7.5em}div:where(.swal2-icon).swal2-success [class^=swal2-success-circular-line][class$=right]{top:-0.6875em;left:1.875em;transform:rotate(-45deg);transform-origin:0 3.75em;border-radius:0 7.5em 7.5em 0}div:where(.swal2-icon).swal2-success .swal2-success-ring{position:absolute;z-index:2;top:-0.25em;left:-0.25em;box-sizing:content-box;width:100%;height:100%;border:.25em solid rgba(165,220,134,.3);border-radius:50%}div:where(.swal2-icon).swal2-success .swal2-success-fix{position:absolute;z-index:1;top:.5em;left:1.625em;width:.4375em;height:5.625em;transform:rotate(-45deg)}div:where(.swal2-icon).swal2-success [class^=swal2-success-line]{display:block;position:absolute;z-index:2;height:.3125em;border-radius:.125em;background-color:#a5dc86}div:where(.swal2-icon).swal2-success [class^=swal2-success-line][class$=tip]{top:2.875em;left:.8125em;width:1.5625em;transform:rotate(45deg)}div:where(.swal2-icon).swal2-success [class^=swal2-success-line][class$=long]{top:2.375em;right:.5em;width:2.9375em;transform:rotate(-45deg)}@container swal2-popup style(--swal2-icon-animations:true){div:where(.swal2-icon).swal2-success.swal2-icon-show .swal2-success-line-tip{animation:swal2-animate-success-line-tip .75s}div:where(.swal2-icon).swal2-success.swal2-icon-show .swal2-success-line-long{animation:swal2-animate-success-line-long .75s}div:where(.swal2-icon).swal2-success.swal2-icon-show .swal2-success-circular-line-right{animation:swal2-rotate-success-circular-line 4.25s ease-in}}[class^=swal2]{-webkit-tap-highlight-color:rgba(0,0,0,0)}.swal2-show{animation:var(--swal2-show-animation)}.swal2-hide{animation:var(--swal2-hide-animation)}.swal2-noanimation{transition:none}.swal2-scrollbar-measure{position:absolute;top:-9999px;width:50px;height:50px;overflow:scroll}.swal2-rtl .swal2-close{margin-right:initial;margin-left:0}.swal2-rtl .swal2-timer-progress-bar{right:0;left:auto}.swal2-toast{box-sizing:border-box;grid-column:1/4 !important;grid-row:1/4 !important;grid-template-columns:min-content auto min-content;padding:1em;overflow-y:hidden;border:var(--swal2-toast-border);background:var(--swal2-background);box-shadow:var(--swal2-toast-box-shadow);pointer-events:auto}.swal2-toast>*{grid-column:2}.swal2-toast h2:where(.swal2-title){margin:.5em 1em;padding:0;font-size:1em;text-align:initial}.swal2-toast .swal2-loading{justify-content:center}.swal2-toast input:where(.swal2-input){height:2em;margin:.5em;font-size:1em}.swal2-toast .swal2-validation-message{font-size:1em}.swal2-toast div:where(.swal2-footer){margin:.5em 0 0;padding:.5em 0 0;font-size:.8em}.swal2-toast button:where(.swal2-close){grid-column:3/3;grid-row:1/99;align-self:center;width:.8em;height:.8em;margin:0;font-size:2em}.swal2-toast div:where(.swal2-html-container){margin:.5em 1em;padding:0;overflow:initial;font-size:1em;text-align:initial}.swal2-toast div:where(.swal2-html-container):empty{padding:0}.swal2-toast .swal2-loader{grid-column:1;grid-row:1/99;align-self:center;width:2em;height:2em;margin:.25em}.swal2-toast .swal2-icon{grid-column:1;grid-row:1/99;align-self:center;width:2em;min-width:2em;height:2em;margin:0 .5em 0 0}.swal2-toast .swal2-icon .swal2-icon-content{display:flex;align-items:center;font-size:1.8em;font-weight:bold}.swal2-toast .swal2-icon.swal2-success .swal2-success-ring{width:2em;height:2em}.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line]{top:.875em;width:1.375em}.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=left]{left:.3125em}.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=right]{right:.3125em}.swal2-toast div:where(.swal2-actions){justify-content:flex-start;height:auto;margin:0;margin-top:.5em;padding:0 .5em}.swal2-toast button:where(.swal2-styled){margin:.25em .5em;padding:.4em .6em;font-size:1em}.swal2-toast .swal2-success{border-color:#a5dc86}.swal2-toast .swal2-success [class^=swal2-success-circular-line]{position:absolute;width:1.6em;height:3em;border-radius:50%}.swal2-toast .swal2-success [class^=swal2-success-circular-line][class$=left]{top:-0.8em;left:-0.5em;transform:rotate(-45deg);transform-origin:2em 2em;border-radius:4em 0 0 4em}.swal2-toast .swal2-success [class^=swal2-success-circular-line][class$=right]{top:-0.25em;left:.9375em;transform-origin:0 1.5em;border-radius:0 4em 4em 0}.swal2-toast .swal2-success .swal2-success-ring{width:2em;height:2em}.swal2-toast .swal2-success .swal2-success-fix{top:0;left:.4375em;width:.4375em;height:2.6875em}.swal2-toast .swal2-success [class^=swal2-success-line]{height:.3125em}.swal2-toast .swal2-success [class^=swal2-success-line][class$=tip]{top:1.125em;left:.1875em;width:.75em}.swal2-toast .swal2-success [class^=swal2-success-line][class$=long]{top:.9375em;right:.1875em;width:1.375em}@container swal2-popup style(--swal2-icon-animations:true){.swal2-toast .swal2-success.swal2-icon-show .swal2-success-line-tip{animation:swal2-toast-animate-success-line-tip .75s}.swal2-toast .swal2-success.swal2-icon-show .swal2-success-line-long{animation:swal2-toast-animate-success-line-long .75s}}.swal2-toast.swal2-show{animation:var(--swal2-toast-show-animation)}.swal2-toast.swal2-hide{animation:var(--swal2-toast-hide-animation)}@keyframes swal2-show{0%{transform:translate3d(0, -50px, 0) scale(0.9);opacity:0}100%{transform:translate3d(0, 0, 0) scale(1);opacity:1}}@keyframes swal2-hide{0%{transform:translate3d(0, 0, 0) scale(1);opacity:1}100%{transform:translate3d(0, -50px, 0) scale(0.9);opacity:0}}@keyframes swal2-animate-success-line-tip{0%{top:1.1875em;left:.0625em;width:0}54%{top:1.0625em;left:.125em;width:0}70%{top:2.1875em;left:-0.375em;width:3.125em}84%{top:3em;left:1.3125em;width:1.0625em}100%{top:2.8125em;left:.8125em;width:1.5625em}}@keyframes swal2-animate-success-line-long{0%{top:3.375em;right:2.875em;width:0}65%{top:3.375em;right:2.875em;width:0}84%{top:2.1875em;right:0;width:3.4375em}100%{top:2.375em;right:.5em;width:2.9375em}}@keyframes swal2-rotate-success-circular-line{0%{transform:rotate(-45deg)}5%{transform:rotate(-45deg)}12%{transform:rotate(-405deg)}100%{transform:rotate(-405deg)}}@keyframes swal2-animate-error-x-mark{0%{margin-top:1.625em;transform:scale(0.4);opacity:0}50%{margin-top:1.625em;transform:scale(0.4);opacity:0}80%{margin-top:-0.375em;transform:scale(1.15)}100%{margin-top:0;transform:scale(1);opacity:1}}@keyframes swal2-animate-error-icon{0%{transform:rotateX(100deg);opacity:0}100%{transform:rotateX(0deg);opacity:1}}@keyframes swal2-rotate-loading{0%{transform:rotate(0deg)}100%{transform:rotate(360deg)}}@keyframes swal2-animate-question-mark{0%{transform:rotateY(-360deg)}100%{transform:rotateY(0)}}@keyframes swal2-animate-i-mark{0%{transform:rotateZ(45deg);opacity:0}25%{transform:rotateZ(-25deg);opacity:.4}50%{transform:rotateZ(15deg);opacity:.8}75%{transform:rotateZ(-5deg);opacity:1}100%{transform:rotateX(0);opacity:1}}@keyframes swal2-toast-show{0%{transform:translateY(-0.625em) rotateZ(2deg)}33%{transform:translateY(0) rotateZ(-2deg)}66%{transform:translateY(0.3125em) rotateZ(2deg)}100%{transform:translateY(0) rotateZ(0deg)}}@keyframes swal2-toast-hide{100%{transform:rotateZ(1deg);opacity:0}}@keyframes swal2-toast-animate-success-line-tip{0%{top:.5625em;left:.0625em;width:0}54%{top:.125em;left:.125em;width:0}70%{top:.625em;left:-0.25em;width:1.625em}84%{top:1.0625em;left:.75em;width:.5em}100%{top:1.125em;left:.1875em;width:.75em}}@keyframes swal2-toast-animate-success-line-long{0%{top:1.625em;right:1.375em;width:0}65%{top:1.25em;right:.9375em;width:0}84%{top:.9375em;right:0;width:1.125em}100%{top:.9375em;right:.1875em;width:1.375em}}</style></head>
<body class="p-4">
<div class="container-fluid max-w-7xl mx-auto">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <div class="bg-light p-3 rounded-circle me-3 text-primary"><i class="fas fa-table fa-lg"></i></div>
                <div><h4 class="mb-0 fw-bold">Creados222</h4><small class="text-muted">Gestión </small></div>
            </div>
            <button class="btn btn-primary shadow-sm rounded-pill px-4" onclick="openModal()"><i class="fas fa-plus me-2"></i> Nuevo Registro</button>
        </div>
        <div class="card-body"><div id="table_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer"><div class="row"><div class="col-sm-12 col-md-6"><div class="dataTables_length" id="table_length"><label>Mostrar <select name="table_length" aria-controls="table" class="form-select form-select-sm"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select> registros</label></div></div><div class="col-sm-12 col-md-6"><div id="table_filter" class="dataTables_filter"><label>Buscar:<input type="search" class="form-control form-control-sm" placeholder="" aria-controls="table"></label></div></div></div><div class="row dt-row"><div class="col-sm-12"><table id="table" class="table table-hover w-100 nowrap align-middle dataTable no-footer dtr-inline" aria-describedby="table_info" style="width: 1099px;"><thead><tr><th class="fw-bold sorting sorting_asc" tabindex="0" aria-controls="table" rowspan="1" colspan="1" style="width: 50px;" aria-sort="ascending" aria-label="ID: Activar para ordenar la columna de manera descendente">ID</th><th class="sorting" tabindex="0" aria-controls="table" rowspan="1" colspan="1" style="width: 99px;" aria-label="Created at: Activar para ordenar la columna de manera ascendente">Created at</th><th class="sorting" tabindex="0" aria-controls="table" rowspan="1" colspan="1" style="width: 104px;" aria-label="Updated at: Activar para ordenar la columna de manera ascendente">Updated at</th><th class="sorting" tabindex="0" aria-controls="table" rowspan="1" colspan="1" style="width: 103px;" aria-label="Created by: Activar para ordenar la columna de manera ascendente">Created by</th><th class="sorting" tabindex="0" aria-controls="table" rowspan="1" colspan="1" style="width: 357px;" aria-label="Pruebesdes: Activar para ordenar la columna de manera ascendente">Pruebesdes</th><th class="sorting" tabindex="0" aria-controls="table" rowspan="1" colspan="1" style="width: 76px;" aria-label="Hago22: Activar para ordenar la columna de manera ascendente">Hago22</th><th class="text-end sorting_disabled" rowspan="1" colspan="1" style="width: 90px;" aria-label="ACCIONES">ACCIONES</th></tr></thead><tbody><tr class="odd"><td class="fw-bold sorting_1 dtr-control">1</td><td><span class="text-muted">-</span></td><td><span class="text-muted">-</span></td><td><span class="text-muted">-</span></td><td>23123</td><td>1</td><td class="text-end"><div class="btn-group"><button class="btn btn-sm btn-light border text-primary" onclick="editItem('eyJpZCI6IjEiLCJjcmVhdGVkX2F0IjpudWxsLCJ1cGRhdGVkX2F0IjpudWxsLCJjcmVhdGVkX2J5IjpudWxsLCJwcnVlYmVzZGVzIjoiMjMxMjMiLCJoYWdvMjIiOiIxIiwiaGFnbzIyX2Rpc3BsYXkiOiIxIn0=')"><i class="fas fa-edit"></i></button><button class="btn btn-sm btn-light border text-danger" onclick="deleteItem('1')"><i class="fas fa-trash"></i></button></div></td></tr><tr class="even"><td class="fw-bold sorting_1 dtr-control">2</td><td></td><td></td><td></td><td></td><td>1</td><td class="text-end"><div class="btn-group"><button class="btn btn-sm btn-light border text-primary" onclick="editItem('eyJpZCI6IjIiLCJjcmVhdGVkX2F0IjoiIiwidXBkYXRlZF9hdCI6IiIsImNyZWF0ZWRfYnkiOiIiLCJwcnVlYmVzZGVzIjoiIiwiaGFnbzIyIjoiMSIsImhhZ28yMl9kaXNwbGF5IjoiMSJ9')"><i class="fas fa-edit"></i></button><button class="btn btn-sm btn-light border text-danger" onclick="deleteItem('2')"><i class="fas fa-trash"></i></button></div></td></tr><tr class="odd"><td class="fw-bold sorting_1 dtr-control">3</td><td><span class="text-muted">-</span></td><td><span class="text-muted">-</span></td><td><span class="text-muted">-</span></td><td>una pregunta una respuesta me escucha...</td><td>1</td><td class="text-end"><div class="btn-group"><button class="btn btn-sm btn-light border text-primary" onclick="editItem('eyJpZCI6IjMiLCJjcmVhdGVkX2F0IjpudWxsLCJ1cGRhdGVkX2F0IjpudWxsLCJjcmVhdGVkX2J5IjpudWxsLCJwcnVlYmVzZGVzIjoidW5hIHByZWd1bnRhIHVuYSByZXNwdWVzdGEgbWUgZXNjdWNoYW4gY29ycmVjdGFtZW50ZSIsImhhZ28yMiI6IjEiLCJoYWdvMjJfZGlzcGxheSI6IjEifQ==')"><i class="fas fa-edit"></i></button><button class="btn btn-sm btn-light border text-danger" onclick="deleteItem('3')"><i class="fas fa-trash"></i></button></div></td></tr></tbody></table><div id="table_processing" class="dataTables_processing card" role="status" style="display: none;">Procesando...<div><div></div><div></div><div></div><div></div></div></div></div></div><div class="row"><div class="col-sm-12 col-md-5"><div class="dataTables_info" id="table_info" role="status" aria-live="polite">Mostrando 1 a 3 de 3 registros</div></div><div class="col-sm-12 col-md-7"><div class="dataTables_paginate paging_simple_numbers" id="table_paginate"><ul class="pagination"><li class="paginate_button page-item previous disabled" id="table_previous"><a aria-controls="table" aria-disabled="true" aria-role="link" data-dt-idx="previous" tabindex="0" class="page-link">Anterior</a></li><li class="paginate_button page-item active"><a href="#" aria-controls="table" aria-role="link" aria-current="page" data-dt-idx="0" tabindex="0" class="page-link">1</a></li><li class="paginate_button page-item next disabled" id="table_next"><a aria-controls="table" aria-disabled="true" aria-role="link" data-dt-idx="next" tabindex="0" class="page-link">Siguiente</a></li></ul></div></div></div></div></div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="mTitle"><i class="fas fa-edit me-2 text-primary"></i> Formulario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4">
                <div class="bg-white rounded-3 p-4 mb-4 border shadow-sm border-top border-primary border-4">
                    <h3 class="fw-bold text-dark mb-1">Completar Datos</h3>
                    <p class="text-muted small mb-0">Rellena los campos a continuación. Los campos con <span class="text-danger">*</span> son obligatorios.</p>
                </div>
                
                <form id="form" onsubmit="return false;">
                    <input type="hidden" id="id" name="id">
<div class="g-card group mb-3">
    <div class="g-card-indicator"></div>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="fw-bold mb-0 text-dark">Created at </label>
        <button type="button" class="btn btn-link text-muted p-0 text-decoration-none" onclick="speakText('Por favor responde: Created at', this)" title="Escuchar"><i class="fas fa-volume-up"></i></button>
    </div>

                    <div class="position-relative d-flex align-items-center">
                        <input type="text" class="g-input pe-4" id="created_at" name="created_at" placeholder="Tu respuesta...">
                        <button type="button" class="btn btn-link position-absolute end-0 text-muted p-1" onclick="startDictation('created_at', this)"><i class="fas fa-microphone"></i></button>
                    </div>
</div>
<div class="g-card group mb-3">
    <div class="g-card-indicator"></div>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="fw-bold mb-0 text-dark">Updated at </label>
        <button type="button" class="btn btn-link text-muted p-0 text-decoration-none" onclick="speakText('Por favor responde: Updated at', this)" title="Escuchar"><i class="fas fa-volume-up"></i></button>
    </div>

                    <div class="position-relative d-flex align-items-center">
                        <input type="text" class="g-input pe-4" id="updated_at" name="updated_at" placeholder="Tu respuesta...">
                        <button type="button" class="btn btn-link position-absolute end-0 text-muted p-1" onclick="startDictation('updated_at', this)"><i class="fas fa-microphone"></i></button>
                    </div>
</div>
<div class="g-card group mb-3">
    <div class="g-card-indicator"></div>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="fw-bold mb-0 text-dark">Created by </label>
        <button type="button" class="btn btn-link text-muted p-0 text-decoration-none" onclick="speakText('Por favor responde: Created by', this)" title="Escuchar"><i class="fas fa-volume-up"></i></button>
    </div>

                    <div class="position-relative d-flex align-items-center">
                        <input type="number" class="g-input pe-4" id="created_by" name="created_by" placeholder="Tu respuesta...">
                        <button type="button" class="btn btn-link position-absolute end-0 text-muted p-1" onclick="startDictation('created_by', this)"><i class="fas fa-microphone"></i></button>
                    </div>
</div>
<div class="g-card group mb-3">
    <div class="g-card-indicator"></div>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="fw-bold mb-0 text-dark">Pruebesdes </label>
        <button type="button" class="btn btn-link text-muted p-0 text-decoration-none" onclick="speakText('Por favor responde: Pruebesdes', this)" title="Escuchar"><i class="fas fa-volume-up"></i></button>
    </div>

                    <div class="position-relative">
                        <textarea class="g-input pe-4" id="pruebesdes" name="pruebesdes" rows="2" placeholder="Tu respuesta..."></textarea>
                        <button type="button" class="btn btn-link position-absolute top-0 end-0 text-muted p-1" onclick="startDictation('pruebesdes', this)"><i class="fas fa-microphone"></i></button>
                    </div>
</div>
<div class="g-card group mb-3">
    <div class="g-card-indicator"></div>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="fw-bold mb-0 text-dark">Hago22 </label>
        <button type="button" class="btn btn-link text-muted p-0 text-decoration-none" onclick="speakText('Por favor responde: Hago22', this)" title="Escuchar"><i class="fas fa-volume-up"></i></button>
    </div>

                    <div class="d-flex gap-2 align-items-center mt-2">
                        <input type="hidden" id="hidden_hago22" name="hago22">
                        <input type="text" id="display_hago22" class="g-input bg-light cursor-pointer" placeholder="Haz clic en Buscar -&gt;" readonly="" onclick="openTableBox('pruebas112', 'id', 'hidden_hago22', 'display_hago22')">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="openTableBox('pruebas112', 'id', 'hidden_hago22', 'display_hago22')"><i class="fas fa-search"></i> Buscar</button>
                    </div>
</div>

                    </form>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary px-4" id="btn-save" onclick="save()">
                    <i class="fas fa-save me-1"></i> Guardar Respuestas
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const API = 'Creados222Controller.php';
    let table, modal;
    
    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        
        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: true, pageLength: 10,
            ajax: { url: API, type: 'POST', data: d => { d.action = 'list'; return JSON.stringify(d); }, contentType: "application/json" },
            columns: [
                // MARKER_COLUMNS_START
                { data: 'id', title: 'ID', width: '50px', className: 'fw-bold' },
{ data: 'created_at', title: 'Created at', defaultContent: '<span class="text-muted">-</span>', render: d => (typeof d === 'string' && d.length>40) ? d.substring(0,37)+'...' : d },
{ data: 'updated_at', title: 'Updated at', defaultContent: '<span class="text-muted">-</span>', render: d => (typeof d === 'string' && d.length>40) ? d.substring(0,37)+'...' : d },
{ data: 'created_by', title: 'Created by', defaultContent: '<span class="text-muted">-</span>', render: d => (typeof d === 'string' && d.length>40) ? d.substring(0,37)+'...' : d },
{ data: 'pruebesdes', title: 'Pruebesdes', defaultContent: '<span class="text-muted">-</span>', render: d => (typeof d === 'string' && d.length>40) ? d.substring(0,37)+'...' : d },
{ data: 'hago22_display', title: 'Hago22', defaultContent: '<span class="text-muted">-</span>' },
{ data: null, title: 'ACCIONES', className: 'text-end', orderable: false, width: '90px', render: row => { const b64 = btoa(unescape(encodeURIComponent(JSON.stringify(row)))); return `<div class='btn-group'><button class='btn btn-sm btn-light border text-primary' onclick="editItem('${b64}')"><i class='fas fa-edit'></i></button><button class='btn btn-sm btn-light border text-danger' onclick="deleteItem('${row.id}')"><i class='fas fa-trash'></i></button></div>`; } }
                // MARKER_COLUMNS_END
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });
        
        fetchRelationsForForm();
    });

    async function fetchRelationsForForm() {
        const selects = document.querySelectorAll('.select2-relation');
        for(let select of selects) {
            const targetTable = select.getAttribute('data-table');
            const displayField = select.getAttribute('data-display') || 'id';
            try {
                const res = await fetch(targetTable.charAt(0).toUpperCase() + targetTable.slice(1) + 'Controller.php', { 
                    method: 'POST', body: JSON.stringify({action:'search_modal'})
                });
                const json = await res.json();
                let html = '<option value="">Elige una opción...</option>';
                if(json.success && json.data) {
                    json.data.forEach(row => {
                        let val = row[displayField] || row.nombre || row.name || row.id;
                        html += `<option value="${row.id}">${val}</option>`;
                    });
                }
                select.innerHTML = html;
                $(select).select2({ dropdownParent: $('#modal') });
            } catch(e){ console.error(e); }
        }
    }

    function openTableBox(targetTable, displayField, hiddenInputId, displayInputId) {
        Swal.fire({
            title: `<div class="text-start fs-5 fw-bold"><i class="fas fa-search text-primary me-2"></i> Buscar en ${targetTable}</div>`,
            html: `<div class="text-start mt-3 border rounded p-2"><table id="swal-tablebox" class="table table-sm table-hover w-100"></table></div>`,
            width: '800px', showConfirmButton: false, showCloseButton: true,
            didOpen: async () => {
                Swal.showLoading();
                try {
                    const ctrl = targetTable.charAt(0).toUpperCase() + targetTable.slice(1) + 'Controller.php';
                    const res = await fetch(ctrl, { method: 'POST', body: JSON.stringify({action:'search_modal'}) });
                    const json = await res.json();
                    Swal.hideLoading();
                    
                    if (json.success && json.data.length > 0) {
                        let cols = Object.keys(json.data[0]).filter(k => !['created_at','updated_at','created_by'].includes(k));
                        let theadHtml = '<tr>';
                        let dtCols = cols.map(c => { theadHtml += `<th>${c}</th>`; return {data: c}; });
                        theadHtml += '<th>Acción</th></tr>';
                        dtCols.push({ data: null, orderable: false, render: function(d,t,r) {
                            let safeId = r.id; let safeText = r[displayField] || r.nombre || r.name || r.id;
                            return `<button onclick="selectTb('${hiddenInputId}','${displayInputId}','${safeId}','${safeText}')" class="btn btn-sm btn-primary">Elegir</button>`;
                        }});
                        
                        document.getElementById('swal-tablebox').innerHTML = `<thead>${theadHtml}</thead><tbody></tbody>`;
                        $('#swal-tablebox').DataTable({ data: json.data, columns: dtCols, pageLength: 5, lengthChange: false });
                    } else {
                        document.getElementById('swal-tablebox').innerHTML = '<tr><td class="text-center p-4">Sin datos</td></tr>';
                    }
                } catch(e) { Swal.showValidationMessage('Error al cargar'); }
            }
        });
    }

    window.selectTb = function(hid, did, val, txt) {
        $('#'+hid).val(val);
        $('#'+did).val(txt).addClass('fw-bold text-primary bg-light');
        Swal.close();
    }

    function encodeFileAsBase64(input, id) {
        if(input.files[0]) {
            const r = new FileReader();
            $('#preview_'+id).html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
            r.onload = e => { 
                $('#hidden_'+id).val(e.target.result); 
                $('#preview_'+id).html('<i class="fas fa-check text-success"></i> Archivo listo');
            };
            r.readAsDataURL(input.files[0]);
        }
    }

    function speakText(text, btn) {
        if (!('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel(); 
        const u = new SpeechSynthesisUtterance(text); u.lang = 'es-ES';
        const i = btn.querySelector('i'); i.classList.replace('text-muted', 'text-primary'); i.classList.add('fa-beat');
        u.onend = () => { i.classList.replace('text-primary', 'text-muted'); i.classList.remove('fa-beat'); };
        window.speechSynthesis.speak(u);
    }

    function startDictation(id, btn) {
        if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) return Swal.fire('Error','Navegador no soporta voz','info');
        const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
        const rec = new SR(); rec.lang = 'es-ES';
        rec.onstart = () => btn.classList.add('mic-listening');
        rec.onresult = e => { 
            let t = e.results[0][0].transcript; let inp = $('#'+id);
            inp.val(inp.is('textarea') && inp.val() ? inp.val()+' '+t : t); 
        };
        rec.onend = () => btn.classList.remove('mic-listening');
        rec.onerror = () => btn.classList.remove('mic-listening');
        rec.start();
    }

    function openModal() { 
        $('#form')[0].reset(); $('#record-id').val(''); 
        $('.select2-relation').val('').trigger('change');
        $('input[type="hidden"]').val('');
        $('div[id^="preview_"]').html('');
        $('input[id^="display_"]').removeClass('fw-bold text-primary bg-light');
        $('#mTitle').html('<i class="fas fa-plus-circle me-2 text-primary"></i> Nuevo Registro'); 
        modal.show(); 
    }
    
    function editItem(b64) { 
        const row = JSON.parse(decodeURIComponent(escape(atob(b64))));
        openModal();
        $('#mTitle').html(`<i class="fas fa-edit me-2 text-primary"></i> Editar Registro #${row.id}`);
        $('#record-id').val(row.id);
        
        Object.keys(row).forEach(k => {
            const el = document.getElementById(k);
            const hid = document.getElementById('hidden_'+k);
            const dis = document.getElementById('display_'+k);
            
            if(hid && dis) { 
                hid.value = row[k]; dis.value = 'ID Asignado: ' + row[k]; dis.classList.add('fw-bold','text-primary'); 
            } else if(hid && k.includes('img') || k.includes('file')) {
                hid.value = row[k]; $('#preview_'+k).html('<i class="fas fa-check text-success"></i> Archivo guardado');
            } else if(el) {
                if(el.type === 'checkbox') el.checked = (row[k] == 1);
                else if(el.type === 'date' && row[k]) $(el).val(row[k].split(' ')[0]);
                else $(el).val(row[k]);
                if($(el).hasClass('select2-relation')) $(el).trigger('change');
            }
        });
    }

    async function save() { 
        if(!document.getElementById('form').checkValidity()) { document.getElementById('form').reportValidity(); return; }
        
        const btn = document.getElementById('btn-save');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...'; btn.disabled = true;
        
        const data = Object.fromEntries(new FormData($('#form')[0])); 
        data.action = data.id ? 'update' : 'create';
        
        // Limpieza de nulos
        Object.keys(data).forEach(k => { if(data[k] === '') data[k] = null; });
        
        try { 
            const res = await fetch(API, { method:'POST', body: JSON.stringify(data) }); 
            const json = await res.json(); 
            if(json.success) { Swal.fire({icon:'success', title:'Guardado', timer:1500, showConfirmButton:false}); modal.hide(); table.ajax.reload(); } 
            else Swal.fire('Error', json.error, 'error'); 
        } catch(e) { Swal.fire('Error', 'Error de red', 'error'); } 
        finally { btn.innerHTML = '<i class="fas fa-save"></i> Guardar Respuestas'; btn.disabled = false; }
    }
    
    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar?', icon:'warning', showCancelButton:true, confirmButtonColor: '#ef4444' }).then(async r => { 
            if(r.isConfirmed) { await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); table.ajax.reload(); } 
        }); 
    }
</script>

</body></html>
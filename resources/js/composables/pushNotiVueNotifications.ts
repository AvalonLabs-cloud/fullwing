import { push as pushNotify } from 'notivue';

export const pushNotiVueNotifications = (
    flash?: object | [string, string] | null,
    type: string = '',
) => {
    if (!flash) return;
    const entry: [string, string] | undefined = Array.isArray(flash)
        ? (flash as [string, string])
        : (Object.entries(flash)[0] as [string, string] | undefined);
    if (!entry) return;

    const [status, message] = entry;
    if (!message) return;

    if (!type) {
        switch (status) {
            case 'authorization_issue':
                pushNotify.info(message);
                break;
            case 'error':
                pushNotify.error(message);
                break;
            case 'success':
                pushNotify.success(message);
                break;
            default:
                break;
        }
    } else {
        switch (status) {
            case 'error':
                pushNotify.error(message);
                break;
            case 'success':
                pushNotify.success(message);
                break;
            default:
                console.log('Unknown status:', status);
                break;
        }
    }
};

type ErrorBag = Record<string, string | string[] | undefined | null>;

export const pushNotificationErrors = () => ({
    push: (errors?: ErrorBag | string | null) => {
        if (!errors) return;
        if (typeof errors === 'string') return void pushNotify.error(errors);
        for (const value of Object.values(errors)) {
            const messages = Array.isArray(value) ? value : [value];
            for (const message of messages) {
                if (message) pushNotify.error(String(message));
            }
        }
    },
});

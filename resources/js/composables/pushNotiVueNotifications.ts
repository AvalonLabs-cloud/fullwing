import { push as pushNotify } from "notivue";

export const pushNotiVueNotifications = (
  flash?: Record<string, string> | [string, string] | null,
  type: string = ""
) => {
  if (!flash) return;
  const entry = Array.isArray(flash) ? flash : Object.entries(flash)[0];
  if (!entry) return;

  const [status, message] = entry;
  if (!message) return;

  if (!type) {
    switch (status) {
      case "authorization_issue":
        pushNotify.info(message);
        break;
      case "error":
        pushNotify.error(message);
        break;
      case "success":
        pushNotify.success(message);
        break;
      default:
        break;
    }
  } else {
    switch (status) {
      case "error":
        pushNotify.error(message);
        break;
      case "success":
        pushNotify.success(message);
        break;
      default:
        console.log("Unknown status:", status);
        break;
    }
  }
};

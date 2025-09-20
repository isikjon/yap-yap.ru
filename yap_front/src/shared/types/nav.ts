import type { TIcon } from "./icons";

export type TNav = {
	path: string;
	name?: string;
	icon?: TIcon;
	action?: string;
};

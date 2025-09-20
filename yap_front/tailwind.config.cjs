/** @type {import('tailwindcss').Config} */
// eslint-disable-next-line no-undef
const plugin = require("tailwindcss/plugin");
import fluid, { extract, fontSize } from "fluid-tailwind";

const defaultTheme = require("tailwindcss/defaultTheme");

export default {
  content: {
    files: ["./index.html", "./src/**/*.{vue,js,ts,jsx,tsx}"],
    extract,
  },
  theme: {
    fontSize,
    screens: {
      sm: "320px",
      m: "475px",
      md: "768px",
      lg: "1366px",
      l: "1700px",
      xl: "1920px",
    },
    extend: {
      fontFamily: {
        body: ["Lato", ...defaultTheme.fontFamily.sans],
      },
      colors: {
        inherit: "inherit",
        blue: "#0A49BC",
        blue_light: "#558DCB",
        black: "#1C1C1C",
        gray: "#777777",
        gray_dark: "#606060",
        gray_light: "#A4A4A4",
        light: "#F2F2F2",
        purple: {
          10: "#7E748120",
        },
        red: {
          900: "#FF0000",
        },
        grey: {
          10: "#A4A4A41C",
          50: "#00000036",
          100: "#F5F5F5",
          300: "#C9C9C9",
          700: "#777777",
          800: "#808080",
        },
        green: "#60D669",
        text:"#606060"
      },

      maxWidth: {
        "1/2": "50%",
      },
      gridTemplateAreas: {
        layout: ["header", "main", "footer"],
      },
      gridTemplateRows: {
        aa1: "repeat(2, auto) 1fr",
        a1: "auto 1fr",
        "1a": "1fr auto",
        "1a1": "1fr auto 1fr",
        a11: "auto 1fr 1fr",
        "11a": "1fr 1fr auto",
        a1a: "auto 1fr auto",
        "1aa": "1fr repeat(2, auto)",
        a1aa: "auto 1fr repeat(2, auto)",
        full: "100%",
      },
    },
  },
  plugins: [
    fluid,
    plugin(function ({ addVariant }) {
      addVariant("fine", "@media (pointer: fine)");
    }),
  ],
};
